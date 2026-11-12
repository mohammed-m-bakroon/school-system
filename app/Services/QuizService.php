<?php

namespace App\Services;

use App\Exceptions\SchoolException;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Quizzes are graded on the server: the correct answers never leave it
 * while a student is taking the quiz.
 */
class QuizService
{
    /**
     * Extra time after the deadline before answers stop being accepted, for
     * slow or interrupted connections.
     */
    public const GRACE_SECONDS = 120;

    /** Starts a new attempt, or returns the one still in progress. */
    public function start(Student $student, Quiz $quiz): QuizAttempt
    {
        if (! $quiz->isOpen()) {
            throw new SchoolException('This quiz is closed.');
        }

        if ($quiz->questions()->count() === 0) {
            throw new SchoolException('This quiz has no questions yet.');
        }

        return Cache::lock("quiz-start:{$quiz->id}:{$student->id}", 10)->block(5, function () use ($student, $quiz) {
            $open = $quiz->attempts()->where('student_id', $student->id)->whereNull('submitted_at')->latest('id')->first();

            if ($open && ! $this->isPastGrace($open)) {
                return $open;
            }

            // An attempt abandoned after its time ran out is graded as it stands.
            if ($open) {
                $this->grade($open, $open->answers ?? []);
            }

            $used = $quiz->attempts()->where('student_id', $student->id)->count();

            if ($used >= $quiz->max_attempts) {
                throw new SchoolException('You have used all your attempts for this quiz.');
            }

            return $quiz->attempts()->create([
                'student_id' => $student->id,
                'started_at' => now(),
            ]);
        });
    }

    /** @param  array<int|string, mixed>  $answers  question id => option index */
    public function submit(QuizAttempt $attempt, array $answers): QuizAttempt
    {
        return DB::transaction(function () use ($attempt, $answers) {
            /** @var QuizAttempt $locked */
            $locked = QuizAttempt::query()->lockForUpdate()->with('quiz.questions')->findOrFail($attempt->id);

            if ($locked->isSubmitted()) {
                throw new SchoolException('This attempt has already been submitted.');
            }

            // Too late: grade only what was saved before (nothing, for now).
            return $this->grade($locked, $this->isPastGrace($locked) ? ($locked->answers ?? []) : $answers);
        });
    }

    /**
     * @return array{attempts_used: int, attempts_left: int, best_percent: ?int, passed: bool, open_attempt_id: ?int}
     */
    public function summaryFor(Student $student, Quiz $quiz): array
    {
        $attempts = $quiz->attempts->where('student_id', $student->id);
        $submitted = $attempts->whereNotNull('submitted_at');
        $open = $attempts->whereNull('submitted_at')->first(fn (QuizAttempt $attempt) => ! $this->isPastGrace($attempt->setRelation('quiz', $quiz)));

        return [
            'attempts_used' => $attempts->count(),
            'attempts_left' => max(0, $quiz->max_attempts - $attempts->count()),
            'best_percent' => $submitted->max('percent'),
            'passed' => $submitted->contains('passed', true),
            'open_attempt_id' => $open?->id,
        ];
    }

    /** Correct answers are shown only once the student cannot try again. */
    public function canReview(QuizAttempt $attempt): bool
    {
        if (! $attempt->isSubmitted()) {
            return false;
        }

        $used = QuizAttempt::query()
            ->where('quiz_id', $attempt->quiz_id)
            ->where('student_id', $attempt->student_id)
            ->count();

        return $used >= $attempt->quiz->max_attempts || ! $attempt->quiz->isOpen();
    }

    public function isPastGrace(QuizAttempt $attempt): bool
    {
        $deadline = $attempt->deadline();

        return $deadline !== null && now()->greaterThan($deadline->copy()->addSeconds(self::GRACE_SECONDS));
    }

    /** @param  array<int|string, mixed>  $answers */
    private function grade(QuizAttempt $attempt, array $answers): QuizAttempt
    {
        $questions = $attempt->quiz->questions;
        $clean = [];
        $score = 0;
        $max = 0;

        foreach ($questions as $question) {
            $max += $question->points;
            $chosen = $answers[$question->id] ?? $answers[(string) $question->id] ?? null;

            if (! is_numeric($chosen)) {
                continue;
            }

            $chosen = (int) $chosen;
            $clean[$question->id] = $chosen;

            if ($chosen === $question->correctIndex()) {
                $score += $question->points;
            }
        }

        $percent = $max > 0 ? (int) round($score / $max * 100) : 0;

        $attempt->update([
            'answers' => $clean,
            'score' => $score,
            'max_score' => $max,
            'percent' => $percent,
            'passed' => $percent >= $attempt->quiz->pass_mark,
            'submitted_at' => now(),
        ]);

        return $attempt;
    }
}
