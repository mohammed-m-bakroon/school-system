<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Filament\Teacher\Resources\Quizzes\Pages\CreateQuiz;
use App\Filament\Teacher\Resources\Quizzes\Pages\ListQuizzes;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Quiz $quiz;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');

        $this->course = Course::factory()->create();
        $this->quiz = Quiz::query()->create([
            'course_id' => $this->course->id,
            'title' => 'Chapter 1 check',
            'pass_mark' => 60,
            'max_attempts' => 2,
            'is_published' => true,
        ]);
        // Q1 (2 points): answer index 1. Q2 (1 point): answer index 0.
        $this->quiz->questions()->create(['text' => '2 + 2 = ?', 'points' => 2, 'position' => 1, 'options' => [
            ['text' => '3', 'is_correct' => false], ['text' => '4', 'is_correct' => true], ['text' => '5', 'is_correct' => false],
        ]]);
        $this->quiz->questions()->create(['text' => 'The sun is a star.', 'points' => 1, 'position' => 2, 'options' => [
            ['text' => 'True', 'is_correct' => true], ['text' => 'False', 'is_correct' => false],
        ]]);

        $this->student = Student::factory()->create();
        $this->student->courses()->attach($this->course->id);
    }

    /** @return array{0: int, 1: int} question ids in order */
    private function questionIds(): array
    {
        return $this->quiz->questions()->pluck('id')->all();
    }

    public function test_starting_a_quiz_never_reveals_the_correct_answers(): void
    {
        $response = $this->actingAs($this->student, 'student')
            ->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")
            ->assertOk()
            ->assertJsonCount(2, 'data.questions')
            ->assertJsonPath('data.questions.0.options', ['3', '4', '5']);

        $this->assertStringNotContainsString('is_correct', $response->getContent());
        $this->assertStringNotContainsString('correct', $response->getContent());
    }

    public function test_answers_are_graded_on_the_server(): void
    {
        [$q1, $q2] = $this->questionIds();
        $this->actingAs($this->student, 'student');

        $attemptId = $this->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")->json('data.attempt_id');

        // Q1 right (2 pts), Q2 wrong: 2/3 = 67% >= 60% pass mark.
        $this->postJson("/api/student/quiz-attempts/{$attemptId}/submit", ['answers' => [$q1 => 1, $q2 => 1]])
            ->assertOk()
            ->assertJsonPath('data.score', 2)
            ->assertJsonPath('data.max_score', 3)
            ->assertJsonPath('data.percent', 67)
            ->assertJsonPath('data.passed', true)
            // One attempt left: answers stay hidden.
            ->assertJsonPath('data.review', null);

        $this->postJson("/api/student/quiz-attempts/{$attemptId}/submit", ['answers' => [$q1 => 1, $q2 => 0]])
            ->assertStatus(422)
            ->assertJsonPath('message', 'This attempt has already been submitted.');
    }

    public function test_attempt_limit_is_enforced_and_review_shown_after_the_last_one(): void
    {
        [$q1, $q2] = $this->questionIds();
        $this->actingAs($this->student, 'student');

        foreach ([1, 2] as $round) {
            $id = $this->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")->assertOk()->json('data.attempt_id');
            $result = $this->postJson("/api/student/quiz-attempts/{$id}/submit", ['answers' => [$q1 => 0]]);
        }

        $result->assertJsonPath('data.passed', false)
            ->assertJsonPath('data.review.0.correct', 1)
            ->assertJsonPath('data.review.0.chosen', 0);

        $this->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")
            ->assertStatus(422)
            ->assertJsonPath('message', 'You have used all your attempts for this quiz.');

        $this->getJson("/api/student/courses/{$this->course->id}/quizzes")
            ->assertJsonPath('data.0.attempts_used', 2)
            ->assertJsonPath('data.0.attempts_left', 0)
            ->assertJsonPath('data.0.best_percent', 0);
    }

    public function test_starting_twice_resumes_the_same_attempt(): void
    {
        $this->actingAs($this->student, 'student');

        $first = $this->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")->json('data.attempt_id');
        $second = $this->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")->json('data.attempt_id');

        $this->assertSame($first, $second);
        $this->assertDatabaseCount('quiz_attempts', 1);
    }

    public function test_answers_sent_after_the_time_limit_are_not_counted(): void
    {
        [$q1, $q2] = $this->questionIds();
        $this->quiz->update(['time_limit_minutes' => 10]);
        $this->actingAs($this->student, 'student');

        $id = $this->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")->json('data.attempt_id');

        $this->travel(13)->minutes(); // 10 min + 2 min grace, then late

        $this->postJson("/api/student/quiz-attempts/{$id}/submit", ['answers' => [$q1 => 1, $q2 => 0]])
            ->assertOk()
            ->assertJsonPath('data.score', 0);
    }

    public function test_a_late_submission_within_the_grace_period_counts(): void
    {
        [$q1, $q2] = $this->questionIds();
        $this->quiz->update(['time_limit_minutes' => 10]);
        $this->actingAs($this->student, 'student');

        $id = $this->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")->json('data.attempt_id');

        $this->travel(11)->minutes();

        $this->postJson("/api/student/quiz-attempts/{$id}/submit", ['answers' => [$q1 => 1, $q2 => 0]])
            ->assertJsonPath('data.percent', 100);
    }

    public function test_students_not_enrolled_and_unpublished_quizzes_are_blocked(): void
    {
        $this->actingAs(Student::factory()->create(), 'student')
            ->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")
            ->assertForbidden();

        $this->flushSession();
        $this->quiz->update(['is_published' => false]);

        $this->actingAs($this->student, 'student')
            ->postJson("/api/student/quizzes/{$this->quiz->id}/attempts")
            ->assertNotFound();

        $this->getJson("/api/student/courses/{$this->course->id}/quizzes")->assertJsonCount(0, 'data');
    }

    public function test_a_student_cannot_submit_someone_elses_attempt(): void
    {
        $attempt = QuizAttempt::query()->create(['quiz_id' => $this->quiz->id, 'student_id' => $this->student->id, 'started_at' => now()]);

        $other = Student::factory()->create();
        $other->courses()->attach($this->course->id);

        $this->actingAs($other, 'student')
            ->postJson("/api/student/quiz-attempts/{$attempt->id}/submit", ['answers' => []])
            ->assertNotFound();
    }

    public function test_teacher_sees_only_their_course_quizzes(): void
    {
        $otherQuiz = Quiz::query()->create(['course_id' => Course::factory()->create()->id, 'title' => 'Other course quiz']);
        $teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true]);

        $this->actingAs($teacher, 'teacher');
        $this->useTeacherPanel();

        Livewire::test(ListQuizzes::class)
            ->assertCanSeeTableRecords([$this->quiz])
            ->assertCanNotSeeTableRecords([$otherQuiz]);

        $this->get("/teacher/{$this->course->id}/quizzes/{$otherQuiz->id}/edit")->assertNotFound();
        $this->get("/teacher/{$otherQuiz->course_id}/quizzes/{$otherQuiz->id}/edit")->assertNotFound();
        $this->get("/teacher/{$this->course->id}/quizzes/{$this->quiz->id}/edit")->assertOk()->assertSee('Results');
    }

    public function test_teacher_creates_a_quiz_in_their_own_course(): void
    {
        $teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true]);
        $this->actingAs($teacher, 'teacher');
        $this->useTeacherPanel();

        $page = Livewire::test(CreateQuiz::class)
            ->fillForm([
                'title' => 'Week 2 quiz',
                'pass_mark' => 50,
                'max_attempts' => 1,
                'is_published' => true,
                'questions' => [[
                    'text' => 'Capital of Palestine?',
                    'points' => 1,
                    'options' => [
                        ['text' => 'Jerusalem', 'is_correct' => true],
                        ['text' => 'Paris', 'is_correct' => false],
                    ],
                ]],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $quiz = Quiz::query()->where('title', 'Week 2 quiz')->sole();
        $this->assertSame($this->course->id, $quiz->course_id);
        $this->assertSame(0, $quiz->questions()->sole()->correctIndex());
    }

    public function test_admin_can_open_the_quiz_pages(): void
    {
        $admin = Admin::query()->create([
            'name' => 'Ada Admin',
            'email' => 'ada@school.test',
            'password' => 'ChangeMe!2026',
            'role' => AdminRole::SuperAdmin,
            'is_active' => true,
        ]);
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

        $this->actingAs($admin, 'admin')->get('/admin/quizzes')->assertOk()->assertSee('Chapter 1 check');
        $this->actingAs($admin, 'admin')->get('/admin/quizzes/create')->assertOk()->assertSee('Add question');
        $this->actingAs($admin, 'admin')->get("/admin/quizzes/{$this->quiz->id}/edit")->assertOk();
    }

    public function test_a_question_needs_exactly_one_correct_answer(): void
    {
        $teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true]);
        $this->actingAs($teacher, 'teacher');
        $this->useTeacherPanel();

        Livewire::test(CreateQuiz::class)
            ->fillForm([
                'title' => 'Broken quiz',
                'pass_mark' => 50,
                'max_attempts' => 1,
                'questions' => [[
                    'text' => 'Pick one',
                    'points' => 1,
                    'options' => [
                        ['text' => 'A', 'is_correct' => true],
                        ['text' => 'B', 'is_correct' => true],
                    ],
                ]],
            ])
            ->call('create')
            ->assertHasFormErrors();

        $this->assertDatabaseMissing('quizzes', ['title' => 'Broken quiz']);
    }
}
