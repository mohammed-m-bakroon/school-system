<?php

namespace Tests\Feature;

use App\Filament\Teacher\Pages\Gradebook;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\LectureProgress;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\GradebookService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class GradebookTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Teacher $teacher;

    private Student $huda;

    private Student $omar;

    /** @var list<Lecture> */
    private array $lectures = [];

    private Quiz $quiz1;

    private Quiz $quiz2;

    private Assignment $homework1;

    private Assignment $homework2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');

        $this->course = Course::factory()->create(['title' => 'Physics']);
        $this->teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true]);
        $this->huda = Student::factory()->create(['name' => 'Huda Saleh']);
        $this->omar = Student::factory()->create(['name' => 'Omar Nasser']);
        $this->huda->courses()->attach($this->course->id);
        $this->omar->courses()->attach($this->course->id);

        foreach (range(1, 4) as $week) {
            $this->lectures[] = Lecture::query()->create(['course_id' => $this->course->id, 'title' => "Week {$week}"]);
        }

        $this->quiz1 = Quiz::query()->create(['course_id' => $this->course->id, 'title' => 'Quiz 1', 'pass_mark' => 60, 'is_published' => true]);
        $this->quiz2 = Quiz::query()->create(['course_id' => $this->course->id, 'title' => 'Quiz 2', 'pass_mark' => 60, 'is_published' => true]);
        // Drafts never count.
        Quiz::query()->create(['course_id' => $this->course->id, 'title' => 'Draft', 'is_published' => false]);

        $this->homework1 = Assignment::query()->create(['course_id' => $this->course->id, 'title' => 'Homework 1', 'max_score' => 20, 'due_at' => now()->subDay()]);
        $this->homework2 = Assignment::query()->create(['course_id' => $this->course->id, 'title' => 'Homework 2', 'max_score' => 10, 'due_at' => now()->addDay()]);
        Assignment::query()->create(['course_id' => $this->course->id, 'title' => 'Draft homework', 'is_published' => false]);

        // Huda: 3 of 4 lectures, two quiz attempts (best 80%, passed), 1 graded and 1 sent homework.
        foreach (array_slice($this->lectures, 0, 3) as $lecture) {
            LectureProgress::query()->create(['student_id' => $this->huda->id, 'lecture_id' => $lecture->id, 'completed_at' => now()]);
        }
        $this->attempt($this->huda, $this->quiz1, 40, false);
        $this->attempt($this->huda, $this->quiz1, 80, true);
        $this->work($this->huda, $this->homework1, score: 15);
        $this->work($this->huda, $this->homework2);
        Certificate::query()->create([
            'student_id' => $this->huda->id,
            'course_id' => $this->course->id,
            'code' => Str::upper(Str::random(12)),
            'student_name' => $this->huda->name,
            'course_title' => 'Physics',
            'issued_at' => now(),
        ]);

        // Omar: nothing at all.
    }

    private function attempt(Student $student, Quiz $quiz, int $percent, bool $passed): void
    {
        QuizAttempt::query()->create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => $percent,
            'max_score' => 100,
            'percent' => $percent,
            'passed' => $passed,
            'started_at' => now()->subMinutes(10),
            'submitted_at' => now(),
        ]);
    }

    private function work(Student $student, Assignment $assignment, ?int $score = null): void
    {
        AssignmentSubmission::query()->create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'file_path' => "assignments/{$assignment->id}/{$student->id}.jpg",
            'file_name' => 'work.jpg',
            'submitted_at' => now(),
            'score' => $score,
            'graded_at' => $score === null ? null : now(),
            'feedback' => $score === null ? null : 'Good.',
        ]);
    }

    public function test_course_results_sum_up_each_students_work(): void
    {
        $rows = app(GradebookService::class)->forCourse($this->course);

        $this->assertSame([$this->huda->id, $this->omar->id], $rows->keys()->all());

        $huda = $rows[$this->huda->id];
        $this->assertSame(3, $huda['lectures_completed']);
        $this->assertSame(4, $huda['lectures_total']);
        $this->assertSame(75, $huda['progress_percent']);
        $this->assertSame(2, $huda['quizzes_total']);
        $this->assertSame(1, $huda['quizzes_taken']);
        $this->assertSame(1, $huda['quizzes_passed']);
        $this->assertSame(80, $huda['quiz_average']);
        $this->assertSame(2, $huda['assignments_total']);
        $this->assertSame(2, $huda['assignments_sent']);
        $this->assertSame(1, $huda['assignments_graded']);
        $this->assertSame(75, $huda['assignment_average']);
        $this->assertNotNull($huda['last_active_at']);
        $this->assertNotNull($huda['certificate_at']);

        $omar = $rows[$this->omar->id];
        $this->assertSame(0, $omar['progress_percent']);
        $this->assertNull($omar['quiz_average']);
        $this->assertNull($omar['assignment_average']);
        $this->assertNull($omar['last_active_at']);
        $this->assertSame(['behind', 'inactive'], app(GradebookService::class)->flags($omar));
        $this->assertSame([], app(GradebookService::class)->flags($huda));
    }

    public function test_results_load_with_a_fixed_number_of_queries_however_many_students(): void
    {
        $count = function (): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            app(GradebookService::class)->forCourse($this->course->fresh());
            $queries = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $queries;
        };

        $before = $count();

        foreach (Student::factory()->count(10)->create() as $student) {
            $student->courses()->attach($this->course->id);
            $this->attempt($student, $this->quiz2, 50, false);
        }

        $this->assertSame($before, $count());
    }

    public function test_teacher_sees_results_filters_them_and_exports_them(): void
    {
        $this->actingAs($this->teacher, 'teacher');
        $this->useTeacherPanel();

        Livewire::test(Gradebook::class)
            ->assertOk()
            ->assertSee('Huda Saleh')
            ->assertSee('3 / 4 (75%)')
            ->assertSee('1 of 2 taken, 1 passed')
            ->assertSee('Omar Nasser')
            ->filterTable('status', 'behind')
            ->assertSee('Omar Nasser')
            ->assertDontSee('Huda Saleh');

        $response = Livewire::test(Gradebook::class)->callAction('export');
        $response->assertFileDownloaded();
    }

    public function test_the_export_is_excel_friendly_and_safe(): void
    {
        $this->omar->update(['name' => '=HYPERLINK("http://evil")']);

        $csv = app(GradebookService::class)->csv($this->course);

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $lines = preg_split('/\r?\n/', trim(substr($csv, 3)));
        $this->assertCount(3, $lines);
        $this->assertStringStartsWith('Student,Email', $lines[0]);
        $this->assertStringContainsString('Huda Saleh', $csv);
        // Formulas are written as text, not run by Excel.
        $this->assertStringContainsString("'=HYPERLINK", $csv);
    }

    public function test_teacher_of_another_course_cannot_see_these_results(): void
    {
        $other = Teacher::factory()->create(['is_active' => true]);

        $this->actingAs($other, 'teacher')->get("/teacher/{$this->course->id}/results")->assertNotFound();
    }

    public function test_student_sees_their_own_grades_only(): void
    {
        $response = $this->actingAs($this->huda, 'student')
            ->getJson('/api/student/grades')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.course.title', 'Physics')
            ->assertJsonPath('data.0.summary.progress_percent', 75)
            ->assertJsonPath('data.0.summary.quiz_average', 80)
            ->assertJsonPath('data.0.quizzes.0.best_percent', 80)
            ->assertJsonPath('data.0.quizzes.0.passed', true)
            ->assertJsonPath('data.0.quizzes.1.best_percent', null)
            ->assertJsonCount(2, 'data.0.assignments')
            ->assertJsonPath('data.0.assignments.0.status', 'graded')
            ->assertJsonPath('data.0.assignments.0.score', 15)
            ->assertJsonPath('data.0.assignments.0.feedback', 'Good.')
            ->assertJsonPath('data.0.assignments.1.status', 'sent');

        $this->assertArrayNotHasKey('email', $response->json('data.0.summary'));

        $this->flushSession();
        $this->actingAs($this->omar, 'student')
            ->getJson('/api/student/grades')
            ->assertJsonPath('data.0.summary.quiz_average', null)
            ->assertJsonPath('data.0.assignments.0.status', 'missed')
            ->assertJsonPath('data.0.assignments.1.status', 'to_do');
    }

    public function test_each_course_keeps_its_own_results_and_the_query_count_stays_fixed(): void
    {
        $chemistry = Course::factory()->create(['title' => 'Chemistry']);
        $this->huda->courses()->attach($chemistry->id);
        $lab = Lecture::query()->create(['course_id' => $chemistry->id, 'title' => 'Lab 1']);
        Lecture::query()->create(['course_id' => $chemistry->id, 'title' => 'Lab 2']);
        LectureProgress::query()->create(['student_id' => $this->huda->id, 'lecture_id' => $lab->id, 'completed_at' => now()]);
        $this->attempt($this->huda, Quiz::query()->create(['course_id' => $chemistry->id, 'title' => 'Acids', 'pass_mark' => 60, 'is_published' => true]), 50, false);

        $grades = app(GradebookService::class)->forStudent($this->huda);

        $this->assertSame(['Chemistry', 'Physics'], array_column(array_column($grades, 'course'), 'title'));
        $this->assertSame(50, $grades[0]['summary']['progress_percent']);
        $this->assertSame(50, $grades[0]['summary']['quiz_average']);
        $this->assertSame(0, $grades[0]['summary']['assignments_total']);
        $this->assertNull($grades[0]['summary']['certificate_at']);
        $this->assertSame(75, $grades[1]['summary']['progress_percent']);
        $this->assertSame(80, $grades[1]['summary']['quiz_average']);
        $this->assertNotNull($grades[1]['summary']['certificate_at']);

        $count = function (): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            app(GradebookService::class)->forStudent($this->huda->fresh());
            $queries = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $queries;
        };
        $before = $count();
        foreach (Course::factory()->count(3)->create() as $course) {
            $this->huda->courses()->attach($course->id);
        }
        $this->assertSame($before, $count());
    }

    public function test_guests_cannot_see_grades(): void
    {
        $this->getJson('/api/student/grades')->assertUnauthorized();
    }
}
