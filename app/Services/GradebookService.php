<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\LectureProgress;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Everything a student has done in a course, in one place: lectures
 * completed, best quiz scores, assignment grades and the certificate.
 *
 * Data is loaded with one grouped query per kind of work for the whole
 * course (never one query per student), so the teacher's results page stays
 * fast for large classes.
 */
class GradebookService
{
    /** Under this share of lectures completed, a student is "behind". */
    public const BEHIND_BELOW_PERCENT = 30;

    /** No activity for this many days makes a student "inactive". */
    public const INACTIVE_AFTER_DAYS = 14;

    /**
     * One summary row per enrolled student, by name.
     *
     * @return Collection<int, array<string, mixed>> keyed by student id
     */
    public function forCourse(Course $course): Collection
    {
        $students = $course->students()->select('students.id', 'students.name', 'students.email')->orderBy('students.name')->get();

        return $this->build($course, $students)->map(fn (array $row): array => $row['summary']);
    }

    /**
     * Every enrolled course of one student, with the summary and each quiz and
     * assignment, for the student's grades page.
     *
     * @return list<array<string, mixed>>
     */
    public function forStudent(Student $student): array
    {
        return $student->courses()->orderBy('courses.title')->get()
            ->map(function (Course $course) use ($student): array {
                $row = $this->build($course, collect([$student]))->first();

                return [
                    'course' => ['id' => $course->id, 'title' => $course->title],
                    'summary' => collect($row['summary'])->except(['student_id', 'name', 'email'])->all(),
                    'quizzes' => $row['quizzes'],
                    'assignments' => $row['assignments'],
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Student>  $students
     * @return Collection<int, array{summary: array<string, mixed>, quizzes: list<array<string, mixed>>, assignments: list<array<string, mixed>>}>
     */
    private function build(Course $course, Collection $students): Collection
    {
        $studentIds = $students->pluck('id')->all();

        $lectureIds = Lecture::query()->where('course_id', $course->id)->pluck('id');

        $progress = LectureProgress::query()
            ->whereIn('lecture_id', $lectureIds)
            ->whereIn('student_id', $studentIds)
            ->groupBy('student_id')
            ->select('student_id')
            ->selectRaw('sum(case when completed_at is not null then 1 else 0 end) as completed')
            ->selectRaw('max(updated_at) as last_at')
            ->get()
            ->keyBy('student_id');

        $quizzes = Quiz::query()->where('course_id', $course->id)->where('is_published', true)
            ->orderBy('created_at')->get(['id', 'title', 'pass_mark']);

        // Best submitted result per student and quiz.
        $best = QuizAttempt::query()
            ->whereIn('quiz_id', $quizzes->pluck('id'))
            ->whereIn('student_id', $studentIds)
            ->whereNotNull('submitted_at')
            ->groupBy('student_id', 'quiz_id')
            ->select('student_id', 'quiz_id')
            ->selectRaw('max(percent) as best_percent')
            ->selectRaw('max(case when passed then 1 else 0 end) as passed')
            ->selectRaw('count(*) as attempts')
            ->selectRaw('max(submitted_at) as last_at')
            ->get()
            ->groupBy('student_id');

        $assignments = Assignment::query()->where('course_id', $course->id)->published()
            ->orderByRaw('due_at is null')->orderBy('due_at')->orderBy('created_at')
            ->get(['id', 'title', 'max_score', 'due_at', 'allow_late']);

        $submissions = AssignmentSubmission::query()
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->whereIn('student_id', $studentIds)
            ->get(['student_id', 'assignment_id', 'score', 'graded_at', 'submitted_at', 'is_late', 'feedback'])
            ->groupBy('student_id');

        $certificates = Certificate::query()
            ->where('course_id', $course->id)
            ->whereIn('student_id', $studentIds)
            ->pluck('issued_at', 'student_id');

        $lectureCount = $lectureIds->count();

        return $students->mapWithKeys(function (Student $student) use (
            $lectureCount, $progress, $quizzes, $best, $assignments, $submissions, $certificates
        ): array {
            $completed = (int) ($progress[$student->id]->completed ?? 0);
            $studentBest = ($best[$student->id] ?? collect())->keyBy('quiz_id');
            $studentWork = ($submissions[$student->id] ?? collect())->keyBy('assignment_id');

            $quizRows = $quizzes->map(fn (Quiz $quiz): array => [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'pass_mark' => $quiz->pass_mark,
                'best_percent' => isset($studentBest[$quiz->id]) ? (int) $studentBest[$quiz->id]->best_percent : null,
                'passed' => isset($studentBest[$quiz->id]) && (int) $studentBest[$quiz->id]->passed === 1,
                'attempts' => (int) ($studentBest[$quiz->id]->attempts ?? 0),
            ])->values();

            $assignmentRows = $assignments->map(function (Assignment $assignment) use ($studentWork): array {
                /** @var AssignmentSubmission|null $work */
                $work = $studentWork[$assignment->id] ?? null;
                $graded = $work?->graded_at !== null;

                return [
                    'id' => $assignment->id,
                    'title' => $assignment->title,
                    'due_at' => $assignment->due_at?->toIso8601String(),
                    'max_score' => $assignment->max_score,
                    'status' => match (true) {
                        $graded => 'graded',
                        $work !== null => 'sent',
                        $assignment->isPastDue() && ! $assignment->allow_late => 'missed',
                        default => 'to_do',
                    },
                    'is_late' => (bool) $work?->is_late,
                    'score' => $graded ? $work->score : null,
                    'percent' => $graded && $assignment->max_score > 0 ? (int) round($work->score / $assignment->max_score * 100) : null,
                    'feedback' => $graded ? $work->feedback : null,
                ];
            })->values();

            $taken = $quizRows->whereNotNull('best_percent');
            $graded = $assignmentRows->whereNotNull('percent');

            $lastActive = collect([
                $progress[$student->id]->last_at ?? null,
                $studentBest->max('last_at'),
                $studentWork->max('submitted_at'),
            ])->filter()->map(fn ($value) => CarbonImmutable::parse($value))->max();

            return [$student->id => [
                'summary' => [
                    'student_id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'lectures_total' => $lectureCount,
                    'lectures_completed' => $completed,
                    'progress_percent' => $lectureCount > 0 ? (int) round($completed / $lectureCount * 100) : 0,
                    'quizzes_total' => $quizRows->count(),
                    'quizzes_taken' => $taken->count(),
                    'quizzes_passed' => $taken->where('passed', true)->count(),
                    'quiz_average' => $taken->isNotEmpty() ? (int) round($taken->avg('best_percent')) : null,
                    'assignments_total' => $assignmentRows->count(),
                    'assignments_sent' => $assignmentRows->whereIn('status', ['sent', 'graded'])->count(),
                    'assignments_graded' => $graded->count(),
                    'assignment_average' => $graded->isNotEmpty() ? (int) round($graded->avg('percent')) : null,
                    'last_active_at' => $lastActive?->toIso8601String(),
                    'certificate_at' => isset($certificates[$student->id]) ? CarbonImmutable::parse($certificates[$student->id])->toIso8601String() : null,
                ],
                'quizzes' => $quizRows->all(),
                'assignments' => $assignmentRows->all(),
            ]];
        });
    }

    /** "behind", "inactive" or null, for the teacher's filters. */
    public function flags(array $row): array
    {
        $flags = [];

        if ($row['lectures_total'] > 0 && $row['progress_percent'] < self::BEHIND_BELOW_PERCENT) {
            $flags[] = 'behind';
        }

        if ($row['last_active_at'] === null || CarbonImmutable::parse($row['last_active_at'])->lt(now()->subDays(self::INACTIVE_AFTER_DAYS))) {
            $flags[] = 'inactive';
        }

        return $flags;
    }

    /**
     * The course results as CSV for Excel: UTF-8 with a byte order mark so
     * Excel shows Arabic names correctly.
     */
    public function csv(Course $course): string
    {
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'Student', 'Email', 'Lectures completed', 'Lectures total', 'Progress %',
            'Quizzes taken', 'Quizzes total', 'Quizzes passed', 'Quiz average %',
            'Assignments sent', 'Assignments total', 'Assignments graded', 'Assignment average %',
            'Last active', 'Certificate',
        ], escape: '');

        foreach ($this->forCourse($course) as $row) {
            fputcsv($handle, [
                self::cell($row['name']), self::cell($row['email']), $row['lectures_completed'], $row['lectures_total'], $row['progress_percent'],
                $row['quizzes_taken'], $row['quizzes_total'], $row['quizzes_passed'], $row['quiz_average'] ?? '',
                $row['assignments_sent'], $row['assignments_total'], $row['assignments_graded'], $row['assignment_average'] ?? '',
                $row['last_active_at'] ? CarbonImmutable::parse($row['last_active_at'])->format('Y-m-d H:i') : '',
                $row['certificate_at'] ? CarbonImmutable::parse($row['certificate_at'])->format('Y-m-d') : '',
            ], escape: '');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    /** A name starting with = + - @ would run as a formula in Excel. */
    private static function cell(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
