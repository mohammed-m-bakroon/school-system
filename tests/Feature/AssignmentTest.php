<?php

namespace Tests\Feature;

use App\Exceptions\SchoolException;
use App\Filament\Teacher\Resources\Assignments\Pages\CreateAssignment;
use App\Filament\Teacher\Resources\Assignments\Pages\EditAssignment;
use App\Filament\Teacher\Resources\Assignments\Pages\ListAssignments;
use App\Filament\Teacher\Resources\Assignments\RelationManagers\SubmissionsRelationManager;
use App\Jobs\SendAnnouncementEmails;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\Teacher;
use App\Notifications\AssignmentGraded;
use App\Services\AssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AssignmentTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Teacher $teacher;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
        Storage::fake(Assignment::DISK);
        Queue::fake();

        $this->course = Course::factory()->create(['title' => 'Physics']);
        $this->teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true, 'name' => 'Ms Huda']);
        $this->student = Student::factory()->create();
        $this->student->courses()->attach($this->course->id);
    }

    private function assignment(array $attributes = []): Assignment
    {
        return Assignment::query()->create($attributes + [
            'course_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'title' => 'Homework 1',
            'due_at' => now()->addDays(3),
            'max_score' => 20,
        ]);
    }

    private function submit(Assignment $assignment, ?Student $student = null, string $name = 'work.jpg')
    {
        return $this->actingAs($student ?? $this->student, 'student')
            ->post("/api/student/assignments/{$assignment->id}/submission", [
                'file' => UploadedFile::fake()->image($name, 800, 600),
                'note' => 'Done!',
            ], ['Accept' => 'application/json']);
    }

    private function asTeacher(?Teacher $teacher = null): void
    {
        $this->actingAs($teacher ?? $this->teacher, 'teacher');
        $this->useTeacherPanel();
    }

    public function test_teacher_sets_an_assignment_and_students_are_told(): void
    {
        $lecture = Lecture::query()->create(['course_id' => $this->course->id, 'title' => 'Week 1']);
        $this->asTeacher();

        Livewire::test(CreateAssignment::class)
            ->fillForm([
                'title' => 'Exercises 1 to 10',
                'instructions' => 'Show your working.',
                'lecture_id' => $lecture->id,
                'due_at' => now()->addWeek()->format('Y-m-d H:i'),
                'max_score' => 10,
                'attachment_path' => UploadedFile::fake()->create('sheet.pdf', 50, 'application/pdf'),
                'announce' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $assignment = Assignment::query()->sole();
        $this->assertSame($this->course->id, $assignment->course_id);
        $this->assertSame($this->teacher->id, $assignment->teacher_id);
        $this->assertSame($lecture->id, $assignment->lecture_id);
        $this->assertSame('sheet.pdf', $assignment->attachment_name);
        Storage::disk(Assignment::DISK)->assertExists($assignment->attachment_path);

        $this->assertSame('New assignment: Exercises 1 to 10', Announcement::query()->sole()->title);
        Queue::assertPushed(SendAnnouncementEmails::class);
    }

    public function test_teacher_only_sees_assignments_of_the_selected_course(): void
    {
        $own = $this->assignment();
        $other = $this->assignment(['course_id' => Course::factory()->create()->id, 'title' => 'Not mine']);
        $this->asTeacher();

        Livewire::test(ListAssignments::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$other]);
    }

    public function test_teacher_cannot_set_homework_under_another_courses_lecture(): void
    {
        $otherLecture = Lecture::query()->create(['course_id' => Course::factory()->create()->id, 'title' => 'Not mine']);
        $this->asTeacher();

        Livewire::test(CreateAssignment::class)
            ->fillForm(['title' => 'Sneaky', 'lecture_id' => $otherLecture->id, 'max_score' => 10])
            ->call('create')
            ->assertHasFormErrors(['lecture_id']);
    }

    public function test_enrolled_student_sees_published_assignments_only(): void
    {
        $published = $this->assignment();
        $this->assignment(['title' => 'Draft', 'is_published' => false]);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/courses/{$this->course->id}/assignments")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $published->id)
            ->assertJsonPath('data.0.can_submit', true)
            ->assertJsonPath('data.0.submission', null);
    }

    public function test_students_not_enrolled_cannot_see_or_submit(): void
    {
        $assignment = $this->assignment();
        $outsider = Student::factory()->create();

        $this->actingAs($outsider, 'student')
            ->getJson("/api/student/courses/{$this->course->id}/assignments")
            ->assertForbidden();
        $this->submit($assignment, $outsider)->assertForbidden();
        $this->assertDatabaseCount('assignment_submissions', 0);
    }

    public function test_drafts_cannot_be_submitted_to(): void
    {
        $this->submit($this->assignment(['is_published' => false]))->assertNotFound();
    }

    public function test_student_sends_work_and_can_replace_it_before_grading(): void
    {
        $assignment = $this->assignment();

        $this->submit($assignment)
            ->assertCreated()
            ->assertJsonPath('data.submission.file_name', 'work.jpg')
            ->assertJsonPath('data.submission.note', 'Done!')
            ->assertJsonPath('data.submission.is_late', false)
            ->assertJsonPath('data.submission.is_graded', false);

        $first = AssignmentSubmission::query()->sole();
        Storage::disk(Assignment::DISK)->assertExists($first->file_path);

        $this->submit($assignment, name: 'better.png')->assertCreated();

        $second = AssignmentSubmission::query()->sole();
        $this->assertSame('better.png', $second->file_name);
        Storage::disk(Assignment::DISK)->assertMissing($first->file_path);
        Storage::disk(Assignment::DISK)->assertExists($second->file_path);
    }

    public function test_scripts_and_large_files_are_refused(): void
    {
        $assignment = $this->assignment();

        $this->actingAs($this->student, 'student')
            ->postJson("/api/student/assignments/{$assignment->id}/submission", [
                'file' => UploadedFile::fake()->create('page.html', 1, 'text/html'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');

        $this->postJson("/api/student/assignments/{$assignment->id}/submission", [
            'file' => UploadedFile::fake()->create('huge.pdf', AssignmentSubmission::MAX_KB + 1, 'application/pdf'),
        ])->assertUnprocessable()->assertJsonValidationErrors('file');
    }

    public function test_late_work_is_refused_unless_the_teacher_accepts_it(): void
    {
        $closed = $this->assignment(['due_at' => now()->subHour()]);
        $this->submit($closed)->assertUnprocessable();

        $late = $this->assignment(['due_at' => now()->subHour(), 'allow_late' => true]);
        $this->submit($late)->assertCreated()->assertJsonPath('data.submission.is_late', true);
    }

    public function test_teacher_grades_work_and_the_student_is_emailed(): void
    {
        Notification::fake();
        $assignment = $this->assignment();
        $this->submit($assignment)->assertCreated();
        $submission = AssignmentSubmission::query()->sole();

        $this->asTeacher();
        Livewire::test(SubmissionsRelationManager::class, ['ownerRecord' => $assignment, 'pageClass' => EditAssignment::class])
            ->assertCanSeeTableRecords([$submission])
            ->callTableAction('grade', $submission, data: ['score' => 18, 'feedback' => 'Very good.'])
            ->assertHasNoTableActionErrors();

        $submission->refresh();
        $this->assertSame(18, $submission->score);
        $this->assertSame('Very good.', $submission->feedback);
        $this->assertSame($this->teacher->id, $submission->graded_by);
        Notification::assertSentTo($this->student, AssignmentGraded::class);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/courses/{$this->course->id}/assignments")
            ->assertJsonPath('data.0.submission.score', 18)
            ->assertJsonPath('data.0.submission.feedback', 'Very good.')
            ->assertJsonPath('data.0.can_submit', false);

        // Graded work is locked.
        $this->submit($assignment)->assertUnprocessable();
    }

    public function test_score_cannot_go_above_the_maximum(): void
    {
        $assignment = $this->assignment();
        $this->submit($assignment)->assertCreated();
        $submission = AssignmentSubmission::query()->sole();

        $this->asTeacher();
        Livewire::test(SubmissionsRelationManager::class, ['ownerRecord' => $assignment, 'pageClass' => EditAssignment::class])
            ->callTableAction('grade', $submission, data: ['score' => 21])
            ->assertHasTableActionErrors(['score']);

        $this->expectException(SchoolException::class);
        app(AssignmentService::class)->grade($submission, 21, null, $this->teacher);
    }

    public function test_reopened_work_can_be_sent_again(): void
    {
        $assignment = $this->assignment();
        $this->submit($assignment)->assertCreated();
        $submission = AssignmentSubmission::query()->sole();
        app(AssignmentService::class)->grade($submission, 5, 'Redo question 3.', $this->teacher);

        $this->asTeacher();
        Livewire::test(SubmissionsRelationManager::class, ['ownerRecord' => $assignment, 'pageClass' => EditAssignment::class])
            ->callTableAction('reopen', $submission);

        $this->assertNull($submission->refresh()->graded_at);
        $this->submit($assignment)->assertCreated();
    }

    public function test_student_opens_their_own_file_and_the_worksheet_but_not_others_work(): void
    {
        Storage::disk(Assignment::DISK)->put('assignment-files/sheet.pdf', '%PDF sheet');
        $assignment = $this->assignment(['attachment_path' => 'assignment-files/sheet.pdf', 'attachment_name' => 'sheet.pdf']);
        $this->submit($assignment)->assertCreated();

        $this->actingAs($this->student, 'student')
            ->get("/api/student/assignments/{$assignment->id}/attachment")
            ->assertOk();
        $this->get("/api/student/assignments/{$assignment->id}/submission/file")->assertOk();

        // A classmate only ever gets their own file; they have none yet.
        $classmate = Student::factory()->create();
        $classmate->courses()->attach($this->course->id);
        // A new browser session: auth.session would sign out a session that changes account.
        $this->flushSession();
        $this->actingAs($classmate, 'student')
            ->getJson("/api/student/assignments/{$assignment->id}/submission/file")
            ->assertNotFound();
    }

    public function test_another_teacher_cannot_grade_this_courses_work(): void
    {
        $assignment = $this->assignment();
        $this->submit($assignment)->assertCreated();
        $submission = AssignmentSubmission::query()->sole();

        $stranger = Teacher::factory()->create(['is_active' => true]);
        $this->assertFalse($stranger->can('update', $submission));
        $this->assertTrue($this->teacher->can('update', $submission));
        $this->assertFalse($stranger->can('view', $assignment));
    }

    public function test_deleting_an_assignment_removes_the_worksheet_and_students_files(): void
    {
        Storage::disk(Assignment::DISK)->put('assignment-files/sheet.pdf', '%PDF sheet');
        $assignment = $this->assignment(['attachment_path' => 'assignment-files/sheet.pdf', 'attachment_name' => 'sheet.pdf']);
        $this->submit($assignment)->assertCreated();
        $file = AssignmentSubmission::query()->sole()->file_path;

        $assignment->delete();

        Storage::disk(Assignment::DISK)->assertMissing('assignment-files/sheet.pdf');
        Storage::disk(Assignment::DISK)->assertMissing($file);
        $this->assertDatabaseCount('assignment_submissions', 0);
    }
}
