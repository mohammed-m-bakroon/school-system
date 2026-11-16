<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Enums\LectureVideoType;
use App\Filament\Teacher\Resources\Lectures\Pages\CreateLecture;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class LectureVideoTest extends TestCase
{
    use RefreshDatabase;

    private const VIDEO_ID = '96b07044de0a9b3e9ec9a1e3331563f0';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
        config(['services.vdocipher.secret' => 'test-secret']);
        Http::preventStrayRequests();
    }

    private function protectedLecture(): Lecture
    {
        return Lecture::query()->create([
            'course_id' => Course::factory()->create()->id,
            'title' => 'Protected lecture',
            'video_type' => LectureVideoType::VdoCipher,
            'video_id' => self::VIDEO_ID,
        ]);
    }

    public function test_enrolled_student_gets_a_watermarked_otp(): void
    {
        Http::fake(['dev.vdocipher.com/*' => Http::response(['otp' => 'otp-123', 'playbackInfo' => 'info-456'])]);

        $lecture = $this->protectedLecture();
        $student = Student::factory()->create(['name' => 'Maya Ali', 'email' => 'maya@school.test']);
        $student->courses()->attach($lecture->course_id);

        $this->actingAs($student, 'student')
            ->getJson("/api/student/lectures/{$lecture->id}/playback")
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertExactJson(['data' => ['type' => 'vdocipher', 'otp' => 'otp-123', 'playback_info' => 'info-456', 'resume_at' => 0]]);

        Http::assertSent(function (HttpRequest $request) use ($student) {
            return $request->url() === 'https://dev.vdocipher.com/api/videos/'.self::VIDEO_ID.'/otp'
                && $request->header('Authorization')[0] === 'Apisecret test-secret'
                && str_contains($request['annotate'], 'maya@school.test')
                && str_contains($request['annotate'], '#'.$student->id)
                && $request['ttl'] === 300;
        });
    }

    public function test_student_not_enrolled_cannot_get_playback(): void
    {
        Http::fake();

        $lecture = $this->protectedLecture();

        $this->actingAs(Student::factory()->create(), 'student')
            ->getJson("/api/student/lectures/{$lecture->id}/playback")
            ->assertForbidden();

        Http::assertNothingSent();
    }

    public function test_guest_cannot_get_playback(): void
    {
        $lecture = $this->protectedLecture();

        $this->getJson("/api/student/lectures/{$lecture->id}/playback")->assertUnauthorized();
    }

    public function test_vdocipher_failure_returns_a_friendly_error(): void
    {
        Http::fake(['dev.vdocipher.com/*' => Http::response(['message' => 'bad'], 500)]);

        $lecture = $this->protectedLecture();
        $student = Student::factory()->create();
        $student->courses()->attach($lecture->course_id);

        $this->actingAs($student, 'student')
            ->getJson("/api/student/lectures/{$lecture->id}/playback")
            ->assertStatus(503)
            ->assertJsonPath('message', 'This video cannot be played right now. Please try again later.');
    }

    public function test_youtube_link_is_played_through_its_embed_url(): void
    {
        $lecture = Lecture::query()->create([
            'course_id' => Course::factory()->create()->id,
            'title' => 'Free preview',
            'video_type' => LectureVideoType::Url,
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10',
        ]);
        $student = Student::factory()->create();
        $student->courses()->attach($lecture->course_id);

        $this->actingAs($student, 'student')
            ->getJson("/api/student/lectures/{$lecture->id}/playback")
            ->assertOk()
            ->assertExactJson(['data' => ['type' => 'url', 'embed_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', 'resume_at' => 0]]);
    }

    public function test_lecture_list_never_exposes_the_video_id(): void
    {
        $lecture = $this->protectedLecture();
        $student = Student::factory()->create();
        $student->courses()->attach($lecture->course_id);

        $response = $this->actingAs($student, 'student')
            ->getJson("/api/student/courses/{$lecture->course_id}/lectures")
            ->assertOk()
            ->assertJsonPath('data.0.has_video', true)
            ->assertJsonPath('data.0.video_type', 'vdocipher');

        $this->assertStringNotContainsString(self::VIDEO_ID, $response->getContent());
    }

    public function test_switching_source_clears_the_old_video_field(): void
    {
        Http::fake(['dev.vdocipher.com/*' => Http::response(['message' => 'ok'])]);
        $lecture = $this->protectedLecture();

        $lecture->update(['video_type' => LectureVideoType::Url, 'video_url' => 'https://vimeo.com/76979871']);
        $this->assertNull($lecture->refresh()->video_id);

        $lecture->update(['video_type' => null]);
        $this->assertNull($lecture->refresh()->video_url);
        $this->assertFalse($lecture->hasVideo());
    }

    private function assertVideoDeleted(string $videoId): void
    {
        Http::assertSent(fn (HttpRequest $request) => $request->method() === 'DELETE'
            && $request->url() === 'https://dev.vdocipher.com/api/videos?videos='.$videoId);
    }

    public function test_deleting_a_lecture_deletes_its_video_from_vdocipher(): void
    {
        Http::fake(['dev.vdocipher.com/*' => Http::response(['message' => 'Successfully deleted 1 videos'])]);
        $lecture = $this->protectedLecture();

        $lecture->delete();

        $this->assertVideoDeleted(self::VIDEO_ID);
    }

    public function test_replacing_a_video_deletes_the_old_one(): void
    {
        Http::fake(['dev.vdocipher.com/*' => Http::response(['message' => 'ok'])]);
        $lecture = $this->protectedLecture();

        $lecture->update(['video_id' => 'replacement456']);

        $this->assertVideoDeleted(self::VIDEO_ID);
        Http::assertSentCount(1);
    }

    public function test_a_video_still_used_by_another_lecture_is_kept(): void
    {
        Http::fake();
        $lecture = $this->protectedLecture();
        Lecture::query()->create([
            'course_id' => $lecture->course_id,
            'title' => 'Same video, second section',
            'video_type' => LectureVideoType::VdoCipher,
            'video_id' => self::VIDEO_ID,
        ]);

        $lecture->delete();

        Http::assertNothingSent();
    }

    public function test_deleting_a_course_deletes_its_lecture_videos(): void
    {
        Http::fake(['dev.vdocipher.com/*' => Http::response(['message' => 'ok'])]);
        $lecture = $this->protectedLecture();

        $lecture->course->delete();

        $this->assertDatabaseMissing('lectures', ['id' => $lecture->id]);
        $this->assertVideoDeleted(self::VIDEO_ID);
    }

    public function test_a_vdocipher_error_does_not_block_deleting_the_lecture(): void
    {
        Http::fake(['dev.vdocipher.com/*' => Http::response(['message' => 'Write actions are temporarily paused'], 423)]);
        $lecture = $this->protectedLecture();

        $lecture->delete();

        $this->assertDatabaseMissing('lectures', ['id' => $lecture->id]);
    }

    public function test_only_youtube_and_vimeo_links_can_be_embedded(): void
    {
        $this->assertSame('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', Lecture::embedUrlFor('https://youtu.be/dQw4w9WgXcQ'));
        $this->assertSame('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', Lecture::embedUrlFor('https://youtube.com/shorts/dQw4w9WgXcQ'));
        $this->assertSame('https://player.vimeo.com/video/76979871', Lecture::embedUrlFor('https://vimeo.com/76979871'));
        $this->assertSame('https://player.vimeo.com/video/76979871?h=abc123', Lecture::embedUrlFor('https://vimeo.com/76979871/abc123'));

        $this->assertNull(Lecture::embedUrlFor('https://evil.example/watch?v=dQw4w9WgXcQ'));
        $this->assertNull(Lecture::embedUrlFor('javascript:alert(1)'));
        $this->assertNull(Lecture::embedUrlFor('https://www.youtube.com/watch?v="><script>'));
    }

    public function test_admin_lecture_form_shows_the_video_section(): void
    {
        $admin = Admin::query()->create([
            'name' => 'Ada Admin',
            'email' => 'ada@school.test',
            'password' => 'ChangeMe!2026',
            'role' => AdminRole::SuperAdmin,
            'is_active' => true,
        ]);
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

        $this->actingAs($admin, 'admin')
            ->get('/admin/lectures/create')
            ->assertOk()
            ->assertSee('Video source')
            ->assertSee('Protected video (VdoCipher)');
    }

    public function test_teacher_gets_a_direct_upload_form_without_seeing_the_api_secret(): void
    {
        Http::fake(['dev.vdocipher.com/api/videos*' => Http::response([
            'videoId' => 'newvideo123',
            'clientPayload' => [
                'policy' => 'pol', 'key' => 'orig/newvideo123', 'x-amz-signature' => 'sig',
                'x-amz-algorithm' => 'AWS4-HMAC-SHA256', 'x-amz-date' => '20261112T000000Z',
                'x-amz-credential' => 'cred', 'uploadLink' => 'https://upload.example-s3.test/',
            ],
        ])]);

        $teacher = Teacher::factory()->create(['is_active' => true]);
        $this->actingAs($teacher, 'teacher');
        Filament::setCurrentPanel('teacher');

        $page = Livewire::test(CreateLecture::class)
            ->assertSee('Video source')
            ->fillForm(['title' => 'Week 2', 'video_type' => 'vdocipher'])
            ->assertSee('Upload video to VdoCipher');

        $result = $page->instance()->callSchemaComponentMethod('form.vdocipher-video-upload', 'createUploadCredentials', ['title' => 'Week 2']);

        $this->assertSame('newvideo123', $result['video_id']);
        $this->assertSame('https://upload.example-s3.test/', $result['upload_url']);
        $this->assertSame('201', $result['fields']['success_action_status']);
        $this->assertStringNotContainsString('test-secret', json_encode($result));

        Http::assertSent(fn (HttpRequest $request) => $request->method() === 'PUT'
            && str_contains($request->url(), 'title=Week+2'));
    }

    public function test_upload_shows_vdocipher_refusal_reason(): void
    {
        Http::fake(['dev.vdocipher.com/*' => Http::response(['message' => 'Validity Expired, Please purchase a plan again'], 403)]);

        $teacher = Teacher::factory()->create(['is_active' => true]);
        $this->actingAs($teacher, 'teacher');
        Filament::setCurrentPanel('teacher');

        $page = Livewire::test(CreateLecture::class)->fillForm(['video_type' => 'vdocipher']);
        $result = $page->instance()->callSchemaComponentMethod('form.vdocipher-video-upload', 'createUploadCredentials', ['title' => 'x']);

        $this->assertSame('VdoCipher did not accept the upload: Validity Expired, Please purchase a plan again', $result['error']);
    }

    public function test_teacher_can_attach_a_vdocipher_video_and_a_wrong_id_is_rejected(): void
    {
        Http::fake([
            'dev.vdocipher.com/api/videos/'.self::VIDEO_ID => Http::response(['id' => self::VIDEO_ID]),
            'dev.vdocipher.com/*' => Http::response(['message' => 'Video not found'], 404),
        ]);

        $teacher = Teacher::factory()->create(['is_active' => true]);
        $this->actingAs($teacher, 'teacher');
        Filament::setCurrentPanel('teacher');

        Livewire::test(CreateLecture::class)
            ->fillForm(['title' => 'Wrong id', 'video_type' => 'vdocipher', 'video_id' => 'abc123'])
            ->call('create')
            ->assertHasFormErrors(['video_id']);

        Livewire::test(CreateLecture::class)
            ->fillForm(['title' => 'Week 1', 'video_type' => 'vdocipher', 'video_id' => self::VIDEO_ID])
            ->call('create')
            ->assertHasNoFormErrors();

        $lecture = Lecture::query()->where('title', 'Week 1')->firstOrFail();
        $this->assertSame($teacher->course_id, $lecture->course_id);
        $this->assertSame(self::VIDEO_ID, $lecture->video_id);
    }
}
