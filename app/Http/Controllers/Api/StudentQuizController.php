<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\Student;
use App\Services\QuizService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StudentQuizController extends Controller
{
    public function __construct(private readonly QuizService $quizzes) {}

    public function index(Request $request, Course $course): JsonResponse
    {
        $student = $this->student($request);
        Gate::forUser($student)->authorize('viewLectures', $course);

        $quizzes = $course->quizzes()
            ->where('is_published', true)
            ->withCount('questions')
            ->with(['attempts' => fn ($query) => $query->where('student_id', $student->id), 'lecture:id,title'])
            ->orderBy('created_at')
            ->get();

        return response()->json(['data' => $quizzes->map(fn (Quiz $quiz): array => [
            'id' => $quiz->id,
            'title' => $quiz->title,
            'description' => $quiz->description,
            'lecture_title' => $quiz->lecture?->title,
            'questions_count' => $quiz->questions_count,
            'time_limit_minutes' => $quiz->time_limit_minutes,
            'pass_mark' => $quiz->pass_mark,
            'max_attempts' => $quiz->max_attempts,
            'available_until' => $quiz->available_until?->toIso8601String(),
            'is_open' => $quiz->isOpen(),
        ] + $this->quizzes->summaryFor($student, $quiz))]);
    }

    /** Starts (or resumes) an attempt and returns the questions without answers. */
    public function start(Request $request, Quiz $quiz): JsonResponse
    {
        $student = $this->student($request);
        Gate::forUser($student)->authorize('viewLectures', $quiz->course);
        abort_unless($quiz->is_published, 404);

        $attempt = $this->quizzes->start($student, $quiz);
        $attempt->setRelation('quiz', $quiz);

        return response()->json(['data' => [
            'attempt_id' => $attempt->id,
            'quiz' => ['id' => $quiz->id, 'title' => $quiz->title, 'description' => $quiz->description, 'pass_mark' => $quiz->pass_mark],
            'deadline' => $attempt->deadline()?->toIso8601String(),
            'server_time' => now()->toIso8601String(),
            'questions' => $quiz->questions->map(fn (QuizQuestion $question): array => [
                'id' => $question->id,
                'text' => $question->text,
                'points' => $question->points,
                'options' => $question->optionTexts(),
            ])->values(),
        ]])->header('Cache-Control', 'no-store');
    }

    public function submit(Request $request, QuizAttempt $attempt): JsonResponse
    {
        $student = $this->student($request);
        abort_unless($attempt->student_id === $student->id, 404);

        $data = $request->validate([
            'answers' => ['present', 'array', 'max:500'],
            'answers.*' => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        $attempt = $this->quizzes->submit($attempt, $data['answers']);

        return $this->result($attempt->fresh(['quiz.questions']));
    }

    public function show(Request $request, QuizAttempt $attempt): JsonResponse
    {
        abort_unless($attempt->student_id === $this->student($request)->id, 404);

        return $this->result($attempt->load('quiz.questions'));
    }

    private function result(QuizAttempt $attempt): JsonResponse
    {
        $review = $this->quizzes->canReview($attempt);

        return response()->json(['data' => [
            'attempt_id' => $attempt->id,
            'quiz_id' => $attempt->quiz_id,
            'quiz_title' => $attempt->quiz->title,
            'submitted' => $attempt->isSubmitted(),
            'score' => $attempt->score,
            'max_score' => $attempt->max_score,
            'percent' => $attempt->percent,
            'passed' => $attempt->passed,
            'pass_mark' => $attempt->quiz->pass_mark,
            // The right answers only once the student cannot try again.
            'review' => $review ? $attempt->quiz->questions->map(fn (QuizQuestion $question): array => [
                'id' => $question->id,
                'text' => $question->text,
                'options' => $question->optionTexts(),
                'chosen' => $attempt->answers[$question->id] ?? null,
                'correct' => $question->correctIndex(),
            ])->values() : null,
        ]])->header('Cache-Control', 'no-store');
    }

    private function student(Request $request): Student
    {
        return $request->user('student');
    }
}
