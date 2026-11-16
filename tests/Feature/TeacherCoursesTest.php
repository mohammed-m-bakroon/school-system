<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Filament\Resources\Teachers\Pages\EditTeacher;
use App\Filament\Teacher\Resources\Lectures\Pages\CreateLecture;
use App\Filament\Teacher\Resources\Lectures\Pages\ListLectures;
use App\Filament\Teacher\Resources\Students\Pages\ListStudents;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\ChatService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** A teacher can teach several courses; the panel shows one course at a time. */
class TeacherCoursesTest extends TestCase
{
    use RefreshDatabase;

    private Course $math;

    private Course $physics;

    private Teacher $teacher;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');

        $this->math = Course::factory()->create(['title' => 'Math']);
        $this->physics = Course::factory()->create(['title' => 'Physics']);
        $this->teacher = Teacher::factory()->teaching($this->math, $this->physics)->create(['is_active' => true]);
    }

    public function test_a_course_can_have_several_teachers_and_a_teacher_several_courses(): void
    {
        $colleague = Teacher::factory()->teaching($this->math)->create();

        $this->assertEqualsCanonicalizing(['Math', 'Physics'], $this->teacher->courses->pluck('title')->all());
        $this->assertEqualsCanonicalizing([$this->teacher->id, $colleague->id], $this->math->teachers->pluck('id')->all());
    }

    public function test_the_panel_opens_on_a_course_and_switches_between_them(): void
    {
        $this->actingAs($this->teacher, 'teacher');

        $this->get('/teacher')->assertRedirect();
        $this->get("/teacher/{$this->math->id}")->assertOk()->assertSee('Physics');
        $this->get("/teacher/{$this->physics->id}")->assertOk();
    }

    public function test_a_teacher_cannot_open_a_course_they_do_not_teach(): void
    {
        $other = Course::factory()->create();

        $this->actingAs($this->teacher, 'teacher')->get("/teacher/{$other->id}")->assertNotFound();
    }

    public function test_pages_show_only_the_selected_course(): void
    {
        $mathLecture = Lecture::query()->create(['course_id' => $this->math->id, 'title' => 'Algebra']);
        $physicsLecture = Lecture::query()->create(['course_id' => $this->physics->id, 'title' => 'Motion']);
        $mathStudent = Student::factory()->create();
        $mathStudent->courses()->attach($this->math->id);
        $physicsStudent = Student::factory()->create();
        $physicsStudent->courses()->attach($this->physics->id);

        $this->actingAs($this->teacher, 'teacher');
        $this->useTeacherPanel($this->math);

        Livewire::test(ListLectures::class)
            ->assertCanSeeTableRecords([$mathLecture])
            ->assertCanNotSeeTableRecords([$physicsLecture]);
        Livewire::test(ListStudents::class)
            ->assertCanSeeTableRecords([$mathStudent])
            ->assertCanNotSeeTableRecords([$physicsStudent]);

        $this->useTeacherPanel($this->physics);

        Livewire::test(ListLectures::class)
            ->assertCanSeeTableRecords([$physicsLecture])
            ->assertCanNotSeeTableRecords([$mathLecture]);
    }

    public function test_a_new_lecture_goes_into_the_selected_course(): void
    {
        $this->actingAs($this->teacher, 'teacher');
        $this->useTeacherPanel($this->physics);

        Livewire::test(CreateLecture::class)
            ->fillForm(['title' => 'Forces'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame($this->physics->id, Lecture::query()->where('title', 'Forces')->value('course_id'));
    }

    public function test_a_teacher_without_a_course_cannot_open_the_panel(): void
    {
        $teacher = Teacher::factory()->create(['course_id' => null, 'is_active' => true]);

        $this->actingAs($teacher, 'teacher')->get('/teacher')->assertForbidden();
    }

    public function test_the_teacher_can_chat_with_students_of_every_course(): void
    {
        $mathStudent = Student::factory()->create();
        $mathStudent->courses()->attach($this->math->id);
        $physicsStudent = Student::factory()->create();
        $physicsStudent->courses()->attach($this->physics->id);
        $outsider = Student::factory()->create();

        $chat = app(ChatService::class);

        $this->assertTrue($chat->canChat($mathStudent, $this->teacher));
        $this->assertTrue($chat->canChat($physicsStudent, $this->teacher));
        $this->assertFalse($chat->canChat($outsider, $this->teacher));
        $this->assertEqualsCanonicalizing(
            [$mathStudent->id, $physicsStudent->id],
            $chat->studentsQueryFor($this->teacher)->pluck('id')->all(),
        );
    }

    public function test_the_student_sees_only_the_courses_they_share_with_the_teacher(): void
    {
        $student = Student::factory()->create();
        $student->courses()->attach($this->math->id);

        $this->actingAs($student, 'student')
            ->getJson('/api/student/chats')
            ->assertJsonPath('data.0.teacher.course', 'Math');
    }

    public function test_public_teacher_page_lists_every_course(): void
    {
        $this->getJson("/api/teachers/{$this->teacher->id}")
            ->assertOk()
            ->assertJsonCount(2, 'data.courses');

        $this->getJson("/api/courses/{$this->math->id}")
            ->assertJsonPath('data.teachers.0.id', $this->teacher->id);
    }

    public function test_admin_assigns_several_courses_to_a_teacher(): void
    {
        $chemistry = Course::factory()->create(['title' => 'Chemistry']);
        $admin = Admin::query()->create([
            'name' => 'Ada', 'email' => 'ada@school.test', 'password' => 'ChangeMe!2026',
            'role' => AdminRole::SuperAdmin, 'is_active' => true,
        ]);
        config(['school.admin_mfa_required' => false]);
        $this->actingAs($admin, 'admin');
        Filament::setCurrentPanel('admin');

        Livewire::test(EditTeacher::class, ['record' => $this->teacher->getRouteKey()])
            ->fillForm(['courses' => [$this->math->id, $chemistry->id]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEqualsCanonicalizing(['Math', 'Chemistry'], $this->teacher->fresh()->courses->pluck('title')->all());
    }
}
