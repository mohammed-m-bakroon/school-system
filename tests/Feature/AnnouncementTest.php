<?php

namespace Tests\Feature;

use App\Filament\Teacher\Resources\Announcements\Pages\CreateAnnouncement;
use App\Filament\Teacher\Resources\Announcements\Pages\ListAnnouncements;
use App\Jobs\SendAnnouncementEmails;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Notifications\NewAnnouncement;
use App\Notifications\PaymentReviewed;
use App\Notifications\StudentResetPassword;
use App\Notifications\StudentVerifyEmail;
use App\Services\AnnouncementService;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
        Notification::fake();
    }

    public function test_students_see_school_news_and_their_own_courses_only(): void
    {
        $mine = Course::factory()->create();
        $other = Course::factory()->create();
        $student = Student::factory()->create();
        $student->courses()->attach($mine->id);

        Announcement::query()->create(['title' => 'School closed Sunday', 'body' => 'Holiday.']);
        Announcement::query()->create(['course_id' => $mine->id, 'title' => 'Exam moved', 'body' => 'To Tuesday.']);
        Announcement::query()->create(['course_id' => $other->id, 'title' => 'Not for you', 'body' => 'Other course.']);

        $this->actingAs($student, 'student')
            ->getJson('/api/student/me')
            ->assertJsonPath('data.unread_announcements', 2);

        $titles = collect($this->getJson('/api/student/announcements')->assertOk()->json('data'))->pluck('title');
        $this->assertEqualsCanonicalizing(['School closed Sunday', 'Exam moved'], $titles->all());

        // Opening the list marks everything as read.
        $this->getJson('/api/student/me')->assertJsonPath('data.unread_announcements', 0);
    }

    public function test_teacher_posts_to_their_course_and_enrolled_students_are_emailed(): void
    {
        $course = Course::factory()->create();
        $enrolled = Student::factory()->create();
        $enrolled->courses()->attach($course->id);
        $outsider = Student::factory()->create();

        $teacher = Teacher::factory()->create(['course_id' => $course->id, 'is_active' => true, 'name' => 'Nora Haddad']);
        $this->actingAs($teacher, 'teacher');
        $this->useTeacherPanel();

        Livewire::test(CreateAnnouncement::class)
            ->fillForm(['title' => 'Homework', 'body' => 'Read chapter 3.', 'send_email' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $announcement = Announcement::query()->sole();
        $this->assertSame($course->id, $announcement->course_id);
        $this->assertSame('Nora Haddad', $announcement->author_name);
        $this->assertNotNull($announcement->emailed_at);

        Notification::assertSentTo($enrolled, NewAnnouncement::class);
        Notification::assertNotSentTo($outsider, NewAnnouncement::class);
    }

    public function test_school_wide_news_goes_to_every_verified_student_once(): void
    {
        $verified = Student::factory()->count(3)->create();
        $unverified = Student::factory()->unverified()->create();
        $announcement = Announcement::query()->create(['title' => 'Welcome', 'body' => 'New term.']);

        $service = app(AnnouncementService::class);
        $this->assertSame(3, $service->email($announcement));
        $this->assertSame(0, $service->email($announcement->refresh()));

        Notification::assertSentTo($verified, NewAnnouncement::class);
        Notification::assertNotSentTo($unverified, NewAnnouncement::class);
        Notification::assertCount(3);
    }

    public function test_announcement_emails_are_sent_by_a_queued_job(): void
    {
        Queue::fake();
        Student::factory()->count(2)->create();
        $announcement = Announcement::query()->create(['title' => 'Welcome', 'body' => 'New term.']);

        $this->assertSame(2, app(AnnouncementService::class)->email($announcement));

        Queue::assertPushed(
            SendAnnouncementEmails::class,
            fn ($job) => $job->announcement->is($announcement),
        );
    }

    public function test_every_email_goes_through_the_queue(): void
    {
        foreach ([
            StudentVerifyEmail::class,
            StudentResetPassword::class,
            PaymentReviewed::class,
            NewAnnouncement::class,
        ] as $class) {
            $this->assertTrue(
                is_subclass_of($class, ShouldQueueAfterCommit::class),
                "{$class} should be queued after commit",
            );
        }
    }

    public function test_teacher_cannot_see_other_courses_or_school_wide_news(): void
    {
        $course = Course::factory()->create();
        $own = Announcement::query()->create(['course_id' => $course->id, 'title' => 'Mine', 'body' => 'x']);
        $other = Announcement::query()->create(['course_id' => Course::factory()->create()->id, 'title' => 'Other', 'body' => 'x']);
        $school = Announcement::query()->create(['title' => 'School', 'body' => 'x']);

        $this->actingAs(Teacher::factory()->create(['course_id' => $course->id, 'is_active' => true]), 'teacher');
        $this->useTeacherPanel();

        Livewire::test(ListAnnouncements::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$other, $school]);

        // Another course's news, opened inside the teacher's own course or
        // by putting the other course in the URL: neither works.
        $this->get("/teacher/{$course->id}/announcements/{$other->id}/edit")->assertNotFound();
        $this->get("/teacher/{$other->course_id}/announcements/{$other->id}/edit")->assertNotFound();
        $this->get("/teacher/{$course->id}/announcements/{$own->id}/edit")->assertOk();
    }
}
