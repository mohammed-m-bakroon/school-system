<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Teacher;
use App\Services\Contracts\CourseCatalogServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class CourseCatalogService implements CourseCatalogServiceInterface
{
    public function courses(): Collection
    {
        return Course::query()
            ->with(['teachers' => fn ($query) => $query->where('teachers.is_active', true)->select(['teachers.id', 'teachers.name', 'teachers.photo'])])
            ->withCount('lectures')
            ->orderBy('title')
            ->get();
    }

    public function course(Course $course): Course
    {
        return $course->load([
            'teachers' => fn ($query) => $query->where('teachers.is_active', true)->select(['teachers.id', 'teachers.name', 'teachers.photo', 'teachers.bio']),
        ])->loadCount('lectures');
    }

    public function teachers(): Collection
    {
        return Teacher::query()
            ->where('is_active', true)
            ->with('courses:id,title,status')
            ->orderBy('name')
            ->get();
    }

    public function teacher(Teacher $teacher): Teacher
    {
        abort_unless($teacher->is_active, 404);

        return $teacher->load('courses:id,title,status,summary');
    }

    public function enrolledCourses(int $studentId): Collection
    {
        return Course::query()
            ->whereHas('enrollments', fn ($query) => $query->where('student_id', $studentId))
            ->with([
                'teachers' => fn ($query) => $query->where('teachers.is_active', true)->select(['teachers.id', 'teachers.name', 'teachers.photo']),
                'certificates' => fn ($query) => $query->where('student_id', $studentId),
            ])
            ->withCount([
                'lectures',
                'lectures as completed_lectures_count' => fn ($query) => $query->whereHas(
                    'progress',
                    fn ($progress) => $progress->where('student_id', $studentId)->whereNotNull('completed_at'),
                ),
            ])
            ->orderBy('title')
            ->get();
    }

    public function lecturesFor(Course $course): Collection
    {
        return $course->lectures()->orderBy('starts_at')->orderBy('title')->get();
    }
}
