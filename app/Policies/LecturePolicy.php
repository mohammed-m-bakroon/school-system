<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Lecture;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

class LecturePolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user instanceof Teacher && $user->is_active && $user->course_id !== null;
    }

    public function view(Authenticatable $user, Lecture $lecture): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user instanceof Teacher && $lecture->course_id === $user->course_id;
    }

    public function create(Authenticatable $user): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user instanceof Teacher && $user->is_active && $user->course_id !== null;
    }

    public function update(Authenticatable $user, Lecture $lecture): bool
    {
        return $this->view($user, $lecture);
    }

    public function delete(Authenticatable $user, Lecture $lecture): bool
    {
        return $this->view($user, $lecture);
    }
}
