<?php

namespace Tests\Feature;

use App\Enums\LectureVideoType;
use App\Enums\VideoUploadStatus;
use App\Filament\Teacher\Resources\Lectures\Pages\CreateLecture;
use App\Jobs\ForwardVideoToVdoCipher;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Teacher;
use App\Models\VideoUpload;
use App\Services\VideoUploadService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class VideoUploadTest extends TestCase
{
    use RefreshDatabase;

    private Teacher $teacher;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.vdocipher.secret' => 'test-secret']);
        Http::preventStrayRequests();
        Storage::fake('local');
        Queue::fake();

        $this->teacher = Teacher::factory()->create(['is_active' => true, 'course_id' => Course::factory()->create()->id]);
        $this->actingAs($this->teacher, 'teacher');
    }

    private static function vdoResponse(string $videoId): array
    {
        return [
            'videoId' => $videoId,
            'clientPayload' => [
                'policy' => 'pol', 'key' => 'orig/'.$videoId, 'x-amz-signature' => 'sig',
                'x-amz-algorithm' => 'AWS4-HMAC-SHA256', 'x-amz-date' => '20261117T000000Z',
                'x-amz-credential' => 'cred', 'uploadLink' => 'https://upload.example-s3.test/',
            ],
        ];
    }

    /** Starts an upload of a 10-byte "video" sent in 4-byte pieces. */
    private function startUpload(string $name = 'week2.mp4'): VideoUpload
    {
        $id = $this->postJson('/teacher/video-uploads', [
            'file_name' => $name, 'file_size' => 10, 'last_modified' => 1763337600000, 'title' => 'Week 2',
        ])->assertOk()->assertJsonPath('data.status', 'receiving')->json('data.id');

        $upload = VideoUpload::query()->findOrFail($id);
        $upload->update(['chunk_size' => 4]);

        return $upload;
    }

    private function sendChunk(VideoUpload $upload, int $offset, string $bytes)
    {
        return $this->post("/teacher/video-uploads/{$upload->id}/chunks", [
            'offset' => $offset,
            'chunk' => UploadedFile::fake()->createWithContent('chunk', $bytes),
        ], ['Accept' => 'application/json']);
    }

    public function test_the_lecture_form_shows_the_upload_button(): void
    {
        Filament::setCurrentPanel('teacher');

        Livewire::test(CreateLecture::class)
            ->fillForm(['title' => 'Week 2', 'video_type' => 'vdocipher'])
            ->assertSee('Upload video to VdoCipher')
            ->assertSee('video-uploads')
            ->assertSee('export the video at 720p');
    }

    public function test_a_video_arrives_in_pieces_and_is_joined_in_order(): void
    {
        $upload = $this->startUpload();

        $this->sendChunk($upload, 0, 'abcd')->assertOk()->assertJsonPath('data.received_bytes', 4);
        $this->sendChunk($upload, 4, 'efgh')->assertOk()->assertJsonPath('data.received_bytes', 8);
        $this->sendChunk($upload, 8, 'ij')->assertOk()
            ->assertJsonPath('data.received_bytes', 10)
            ->assertJsonPath('data.status', 'received');

        $this->assertSame('abcdefghij', file_get_contents($upload->fresh()->path()));
    }

    public function test_picking_the_same_file_again_resumes_where_it_stopped(): void
    {
        $upload = $this->startUpload();
        $this->sendChunk($upload, 0, 'abcd');

        $this->postJson('/teacher/video-uploads', [
            'file_name' => 'week2.mp4', 'file_size' => 10, 'last_modified' => 1763337600000,
        ])->assertJsonPath('data.id', $upload->id)->assertJsonPath('data.received_bytes', 4);
    }

    public function test_a_piece_for_the_wrong_position_is_refused_with_the_right_one(): void
    {
        $upload = $this->startUpload();
        $this->sendChunk($upload, 0, 'abcd');

        // The browser did not see the answer and sends the first piece again.
        $this->sendChunk($upload, 0, 'abcd')->assertStatus(409)->assertJsonPath('data.received_bytes', 4);

        $this->assertSame('abcd', file_get_contents($upload->path()));
    }

    public function test_an_incomplete_piece_is_refused(): void
    {
        $upload = $this->startUpload();

        $this->sendChunk($upload, 0, 'ab')->assertStatus(422);
        $this->assertSame(0, $upload->fresh()->received_bytes);
    }

    public function test_bytes_left_by_a_broken_request_are_dropped(): void
    {
        $upload = $this->startUpload();
        $this->sendChunk($upload, 0, 'abcd');
        // A request that died half-way wrote extra bytes but was not confirmed.
        file_put_contents($upload->path(), 'XX', FILE_APPEND);

        $this->sendChunk($upload, 4, 'efgh')->assertOk();

        $this->assertSame('abcdefgh', file_get_contents($upload->path()));
    }

    public function test_completing_creates_the_video_and_queues_sending_it(): void
    {
        Http::fake(['dev.vdocipher.com/api/videos*' => Http::response(self::vdoResponse('newvideo123'))]);
        $upload = $this->startUpload();
        $this->sendChunk($upload, 0, 'abcd');

        $this->postJson("/teacher/video-uploads/{$upload->id}/complete")->assertStatus(422);

        $this->sendChunk($upload, 4, 'efgh');
        $this->sendChunk($upload, 8, 'ij');

        $response = $this->postJson("/teacher/video-uploads/{$upload->id}/complete")
            ->assertOk()
            ->assertJsonPath('data.video_id', 'newvideo123')
            ->assertJsonPath('data.status', 'sending');

        $this->assertStringNotContainsString('test-secret', $response->getContent());
        $this->assertStringNotContainsString('x-amz-signature', $response->getContent());
        Queue::assertPushedOn('video-uploads', ForwardVideoToVdoCipher::class);
        Http::assertSent(fn (HttpRequest $request) => $request->method() === 'PUT' && str_contains($request->url(), 'title=Week+2'));
    }

    public function test_the_job_sends_the_file_to_vdocipher_and_deletes_it(): void
    {
        $upload = $this->readyToSend();
        Http::fake(['upload.example-s3.test/*' => Http::response('', 201)]);

        (new ForwardVideoToVdoCipher($upload))->handle(app(VideoUploadService::class));

        $this->assertSame(VideoUploadStatus::Done, $upload->fresh()->status);
        $this->assertFileDoesNotExist($upload->path());
        Http::assertSent(fn (HttpRequest $request) => $request->url() === 'https://upload.example-s3.test/'
            && collect($request->data())->last()['name'] === 'file');
    }

    public function test_an_expired_upload_form_gets_a_new_video_and_lectures_follow_it(): void
    {
        $upload = $this->readyToSend();
        $lecture = Lecture::query()->create([
            'course_id' => $this->teacher->course_id,
            'title' => 'Week 2',
            'video_type' => LectureVideoType::VdoCipher,
            'video_id' => 'oldvideo1',
        ]);

        Http::fake([
            'upload.example-s3.test/*' => Http::sequence()->push('Policy expired', 403)->push('', 201),
            'dev.vdocipher.com/api/videos*' => Http::response(self::vdoResponse('newvideo2')),
        ]);

        (new ForwardVideoToVdoCipher($upload))->handle(app(VideoUploadService::class));

        $this->assertSame('newvideo2', $upload->fresh()->video_id);
        $this->assertSame(VideoUploadStatus::Done, $upload->fresh()->status);
        $this->assertSame('newvideo2', $lecture->fresh()->video_id);
    }

    public function test_a_failed_send_can_be_retried(): void
    {
        $upload = $this->readyToSend();
        Http::fake(['upload.example-s3.test/*' => Http::response('down', 503)]);

        $job = new ForwardVideoToVdoCipher($upload);

        try {
            $job->handle(app(VideoUploadService::class));
            $this->fail('A server error should make the job retry.');
        } catch (RuntimeException) {
            $job->failed(new RuntimeException('VdoCipher storage refused the file: HTTP 503'));
        }

        $this->getJson("/teacher/video-uploads/{$upload->id}")->assertJsonPath('data.status', 'failed');

        $this->postJson("/teacher/video-uploads/{$upload->id}/complete")->assertJsonPath('data.status', 'sending');
        Queue::assertPushed(ForwardVideoToVdoCipher::class);
    }

    public function test_another_teacher_cannot_add_to_someone_elses_upload(): void
    {
        $other = Teacher::factory()->create(['is_active' => true]);
        $upload = app(VideoUploadService::class)->start($other, 'theirs.mp4', 10, 1, 'Theirs');

        $this->sendChunk($upload, 0, 'abcd')->assertNotFound();
        $this->postJson("/teacher/video-uploads/{$upload->id}/complete")->assertNotFound();
    }

    public function test_guests_cannot_upload(): void
    {
        auth('teacher')->logout();

        $this->postJson('/teacher/video-uploads', ['file_name' => 'a.mp4', 'file_size' => 10, 'last_modified' => 1])
            ->assertUnauthorized();
    }

    public function test_files_over_4_gb_are_refused(): void
    {
        $this->postJson('/teacher/video-uploads', [
            'file_name' => 'huge.mp4', 'file_size' => VideoUploadService::MAX_BYTES + 1, 'last_modified' => 1,
        ])->assertStatus(422);
    }

    public function test_cleanup_removes_abandoned_uploads(): void
    {
        $abandoned = $this->startUpload('old.mp4');
        $this->sendChunk($abandoned, 0, 'abcd');
        $recent = $this->startUpload('new.mp4');
        VideoUpload::query()->whereKey($abandoned->id)->update(['updated_at' => now()->subDays(3)]);

        $this->artisan('videos:clean-uploads')->assertSuccessful();

        $this->assertModelMissing($abandoned);
        $this->assertFileDoesNotExist($abandoned->path());
        $this->assertModelExists($recent);
    }

    private function readyToSend(): VideoUpload
    {
        $upload = $this->startUpload();
        Storage::disk('local')->put('video-uploads/'.$upload->id.'.part', 'abcdefghij');

        $upload->update([
            'received_bytes' => 10,
            'status' => VideoUploadStatus::Sending,
            'video_id' => 'oldvideo1',
            'upload_credentials' => [
                'video_id' => 'oldvideo1',
                'upload_url' => 'https://upload.example-s3.test/',
                'fields' => ['policy' => 'pol', 'key' => 'orig/oldvideo1', 'success_action_status' => '201'],
            ],
        ]);

        return $upload;
    }
}
