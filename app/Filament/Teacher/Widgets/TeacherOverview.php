<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Lecture;
use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class TeacherOverview extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected function getStats(): array
    {
        $teacher = Auth::guard('teacher')->user();
        $courseId = $teacher?->course_id;

        return [
            Stat::make('Course', $teacher?->course?->title ?? 'Not assigned'),
            Stat::make('Lectures', (string) Lecture::query()->where('course_id', $courseId ?? 0)->count()),
            Stat::make('Students', (string) Student::query()->whereHas('enrollments', fn ($query) => $query->where('course_id', $courseId ?? 0))->count()),
        ];
    }
}
