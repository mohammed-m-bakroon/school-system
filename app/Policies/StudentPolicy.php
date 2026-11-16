<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

class StudentPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user instanceof Teacher && $user->courses()->exists();
    }

    public function view(Authenticatable $user, Student $student): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user instanceof Teacher
            && $student->enrollments()->whereIn('course_id', $user->courses()->select('courses.id'))->exists();
    }

    public function create(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function update(Authenticatable $user, Student $student): bool
    {
        return $user instanceof Admin;
    }

    public function delete(Authenticatable $user, Student $student): bool
    {
        return $user instanceof Admin;
    }
}
