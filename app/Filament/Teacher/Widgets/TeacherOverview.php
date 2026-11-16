<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Certificate;
use App\Models\Lecture;
use App\Models\LectureProgress;
use App\Models\Student;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TeacherOverview extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected function getStats(): array
    {
        // The course chosen in the panel's course switcher.
        $course = Filament::getTenant();
        $courseId = (int) ($course?->getKey() ?? 0);

        $lectures = Lecture::query()->where('course_id', $courseId)->count();
        $students = Student::query()->whereHas('enrollments', fn ($query) => $query->where('course_id', $courseId))->count();

        // Completed lectures by students who are still enrolled, out of every
        // lecture for every student: the class's average progress.
        $completed = LectureProgress::query()
            ->whereNotNull('completed_at')
            ->whereHas('lecture', fn ($query) => $query->where('course_id', $courseId))
            ->whereHas('student.enrollments', fn ($query) => $query->where('course_id', $courseId))
            ->count();
        $average = $lectures > 0 && $students > 0 ? (int) round($completed / ($lectures * $students) * 100) : 0;

        $activeThisWeek = LectureProgress::query()
            ->where('last_watched_at', '>=', now()->subDays(7))
            ->whereHas('lecture', fn ($query) => $query->where('course_id', $courseId))
            ->distinct()
            ->count('student_id');

        return [
            Stat::make('Course', $course?->title ?? '—'),
            Stat::make('Lectures', (string) $lectures),
            Stat::make('Students', (string) $students),
            Stat::make('Average progress', $average.'%')->description('Lectures completed across the class'),
            Stat::make('Watched this week', (string) $activeThisWeek)->description('Students who watched a lecture'),
            Stat::make('Certificates issued', (string) Certificate::query()->where('course_id', $courseId)->count()),
        ];
    }
}
