<?php

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\LectureVideoType;
use App\Exceptions\SchoolException;
use App\Filament\Teacher\Resources\Students\Pages\ListStudents;
use App\Filament\Teacher\Widgets\LectureEngagement;
use App\Filament\Teacher\Widgets\TeacherOverview;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\LectureProgress;
use App\Models\Student;
use App\Models\Teacher;
use App\Notifications\CertificateIssued;
use App\Services\CertificateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class WatchProgressTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Lecture $video;

    private Lecture $reading;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');

        $this->course = Course::factory()->create(['title' => 'Physics']);
        $this->video = Lecture::query()->create([
            'course_id' => $this->course->id,
            'title' => 'Motion',
            'video_type' => LectureVideoType::Url,
            'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ]);
        $this->reading = Lecture::query()->create(['course_id' => $this->course->id, 'title' => 'Reading']);

        $this->student = Student::factory()->create(['name' => 'سارة أحمد', 'gender' => Gender::Female]);
        $this->student->courses()->attach($this->course->id);
    }

    /** Pretends the student pressed play the given number of seconds ago. */
    private function startedWatching(int $secondsAgo): void
    {
        LectureProgress::query()->updateOrCreate(
            ['student_id' => $this->student->id, 'lecture_id' => $this->video->id],
            ['started_at' => now()->subSeconds($secondsAgo), 'last_watched_at' => now()->subSeconds($secondsAgo)],
        );
    }

    private function report(array $body)
    {
        return $this->actingAs($this->student, 'student')
            ->postJson("/api/student/lectures/{$this->video->id}/watch", $body);
    }

    public function test_watched_segments_add_up_and_position_is_saved(): void
    {
        $this->startedWatching(60);

        // 100-second video = 10 segments; 4 watched.
        $this->report(['position' => 42, 'duration' => 100, 'segments' => [0, 1, 2, 3]])
            ->assertOk()
            ->assertJsonPath('data.watched_percent', 40)
            ->assertJsonPath('data.position_seconds', 42)
            ->assertJsonPath('data.completed', false);

        // Rewatching a segment does not count twice.
        $this->report(['position' => 30, 'duration' => 100, 'segments' => [2, 3]])
            ->assertJsonPath('data.watched_percent', 40);
    }

    public function test_watching_ninety_percent_completes_the_lecture(): void
    {
        $this->startedWatching(120);

        $this->report(['position' => 95, 'duration' => 100, 'segments' => range(0, 8)])
            ->assertJsonPath('data.watched_percent', 90)
            ->assertJsonPath('data.completed', true);

        $this->assertNotNull(LectureProgress::query()->sole()->completed_at);
    }

    public function test_a_report_cannot_add_more_than_could_have_been_played(): void
    {
        // Exactly 10 seconds must pass, however slow the test machine is.
        $this->freezeTime();
        $this->startedWatching(10);

        // 10 seconds at up to 2x speed is 2 segments, plus a small allowance.
        $this->report(['position' => 600, 'duration' => 600, 'segments' => range(0, 59)])
            ->assertJsonPath('data.completed', false);

        $this->assertSame(4, substr_count(LectureProgress::query()->sole()->watched_segments, '1'));
    }

    public function test_a_shorter_reported_duration_does_not_shrink_the_video(): void
    {
        $this->startedWatching(60);
        $this->report(['position' => 10, 'duration' => 100, 'segments' => [0]]);

        $this->report(['position' => 10, 'duration' => 10, 'segments' => [0]])
            ->assertJsonPath('data.watched_percent', 10)
            ->assertJsonPath('data.completed', false);
    }

    public function test_playback_returns_where_to_resume(): void
    {
        LectureProgress::query()->create([
            'student_id' => $this->student->id,
            'lecture_id' => $this->video->id,
            'started_at' => now()->subDay(),
            'position_seconds' => 754,
            'duration_seconds' => 1800,
        ]);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/lectures/{$this->video->id}/playback")
            ->assertOk()
            ->assertJsonPath('data.resume_at', 754);

        $this->getJson("/api/student/courses/{$this->course->id}/lectures")
            ->assertJsonPath('data.0.resume_at', 754);
    }

    public function test_a_nearly_finished_video_starts_from_the_beginning(): void
    {
        $progress = new LectureProgress(['position_seconds' => 1795, 'duration_seconds' => 1800]);

        $this->assertSame(0, $progress->resumeAt());
    }

    public function test_continue_watching_returns_the_latest_unfinished_lecture(): void
    {
        $this->actingAs($this->student, 'student')
            ->getJson('/api/student/continue-watching')
            ->assertOk()
            ->assertJsonPath('data', null);

        $this->startedWatching(60);
        $this->report(['position' => 40, 'duration' => 600, 'segments' => [0, 1, 2, 3]]);

        $this->getJson('/api/student/continue-watching')
            ->assertJsonPath('data.lecture.id', $this->video->id)
            ->assertJsonPath('data.course.title', 'Physics')
            ->assertJsonPath('data.position_seconds', 40);
    }

    public function test_continue_watching_skips_courses_the_student_left(): void
    {
        $this->startedWatching(60);
        $this->report(['position' => 40, 'duration' => 600, 'segments' => [0]]);
        $this->student->courses()->detach($this->course->id);

        $this->getJson('/api/student/continue-watching')->assertJsonPath('data', null);
    }

    public function test_video_lectures_cannot_be_ticked_by_hand(): void
    {
        $this->actingAs($this->student, 'student')
            ->postJson("/api/student/lectures/{$this->video->id}/progress", ['completed' => true])
            ->assertStatus(422);

        $this->postJson("/api/student/lectures/{$this->reading->id}/progress", ['completed' => true])
            ->assertOk()
            ->assertJsonPath('data.completed', true);
    }

    public function test_students_not_enrolled_cannot_report_watching(): void
    {
        $this->actingAs(Student::factory()->create(), 'student')
            ->postJson("/api/student/lectures/{$this->video->id}/watch", ['position' => 1, 'duration' => 100, 'segments' => []])
            ->assertForbidden();
    }

    private function teacher(): Teacher
    {
        $teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true]);
        $this->actingAs($teacher, 'teacher');
        $this->useTeacherPanel();

        return $teacher;
    }

    public function test_students_cannot_issue_their_own_certificate(): void
    {
        foreach ([$this->video, $this->reading] as $lecture) {
            LectureProgress::query()->create(['student_id' => $this->student->id, 'lecture_id' => $lecture->id, 'completed_at' => now()]);
        }

        // Finishing every lecture does not issue anything by itself.
        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/courses/{$this->course->id}/certificate")
            ->assertOk()
            ->assertJsonPath('data', null);

        $this->postJson("/api/student/courses/{$this->course->id}/certificate")->assertStatus(405);
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_teacher_gives_a_certificate_and_the_student_is_emailed(): void
    {
        Notification::fake();
        $teacher = $this->teacher();

        // The teacher decides: progress is not required.
        Livewire::test(ListStudents::class)
            ->assertTableActionVisible('giveCertificate', $this->student)
            ->callTableAction('giveCertificate', $this->student)
            ->assertNotified('Certificate given. The student was emailed the link.');

        $certificate = Certificate::query()->sole();
        $this->assertSame($teacher->id, $certificate->issued_by_teacher_id);
        $this->assertMatchesRegularExpression('/^[A-Z2-9]{4}-[A-Z2-9]{4}-[A-Z2-9]{4}$/', $certificate->code);
        Notification::assertSentTo($this->student, CertificateIssued::class);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/courses/{$this->course->id}/certificate")
            ->assertJsonPath('data.code', $certificate->code);
        $this->getJson('/api/student/courses')->assertJsonPath('data.0.certificate_url', $certificate->url());

        // Anyone with the link can see it, without signing in.
        auth('student')->logout();
        $this->get('/certificates/'.$certificate->code)
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('سارة أحمد')
            ->assertSee('Physics')
            ->assertSee('الطالبة')
            ->assertSee($certificate->code);

        $this->get('/certificates/AAAA-BBBB-CCCC')->assertNotFound();
    }

    public function test_teacher_can_take_a_certificate_back(): void
    {
        $teacher = $this->teacher();
        $certificate = app(CertificateService::class)->issue($this->student, $this->course, $teacher);

        Livewire::test(ListStudents::class)
            ->assertTableActionHidden('giveCertificate', $this->student)
            ->callTableAction('revokeCertificate', $this->student);

        $this->assertDatabaseCount('certificates', 0);
        $this->get('/certificates/'.$certificate->code)->assertNotFound();
    }

    public function test_a_student_gets_one_certificate_per_course(): void
    {
        $teacher = $this->teacher();
        app(CertificateService::class)->issue($this->student, $this->course, $teacher);

        $this->expectException(SchoolException::class);
        app(CertificateService::class)->issue($this->student, $this->course, $teacher);
    }

    public function test_teachers_cannot_certify_other_courses_or_unenrolled_students(): void
    {
        $other = Teacher::factory()->create(['course_id' => Course::factory()->create()->id]);

        try {
            app(CertificateService::class)->issue($this->student, $this->course, $other);
            $this->fail('Issued for another teacher\'s course.');
        } catch (SchoolException $exception) {
            $this->assertSame(403, $exception->status);
        }

        $this->expectException(SchoolException::class);
        app(CertificateService::class)->issue(Student::factory()->create(), $this->course, $this->teacher());
    }

    public function test_certificate_keeps_the_name_it_was_issued_with(): void
    {
        $certificate = Certificate::query()->create([
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
            'code' => 'ABCD-EFGH-JKMN',
            'student_name' => 'سارة أحمد',
            'course_title' => 'Physics',
            'issued_at' => now(),
        ]);
        $this->student->update(['name' => 'Someone Else']);

        $this->get($certificate->url())->assertSee('سارة أحمد')->assertDontSee('Someone Else');
    }

    public function test_teacher_dashboard_shows_engagement(): void
    {
        LectureProgress::query()->create([
            'student_id' => $this->student->id,
            'lecture_id' => $this->video->id,
            'started_at' => now(),
            'last_watched_at' => now(),
            'watched_percent' => 64,
            'completed_at' => null,
        ]);
        LectureProgress::query()->create([
            'student_id' => $this->student->id,
            'lecture_id' => $this->reading->id,
            'started_at' => now(),
            'completed_at' => now(),
        ]);

        $teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true]);
        $this->actingAs($teacher, 'teacher');
        $this->useTeacherPanel();

        Livewire::test(LectureEngagement::class)
            ->assertCanSeeTableRecords([$this->video, $this->reading])
            ->assertSee('64%');

        Livewire::test(TeacherOverview::class)
            ->assertSee('Average progress')
            ->assertSee('50%')
            ->assertSee('Certificates issued');
    }
}
