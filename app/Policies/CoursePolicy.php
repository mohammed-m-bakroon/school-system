<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Contracts\Auth\Authenticatable;

class CoursePolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function view(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Admin;
    }

    public function create(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function update(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Admin;
    }

    public function delete(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Admin;
    }

    public function viewLectures(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Student
            && $user->enrollments()->where('course_id', $course->id)->exists();
    }

    public function enroll(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Student;
    }
}
