<?php

namespace App\Services\Contracts;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Collection;

interface CourseCatalogServiceInterface
{
    public function courses(): Collection;

    public function course(Course $course): Course;

    public function teachers(): Collection;

    public function teacher(Teacher $teacher): Teacher;

    public function enrolledCourses(int $studentId): Collection;

    public function lecturesFor(Course $course): Collection;
}
