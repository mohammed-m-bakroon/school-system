<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\CourseMaterial;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

/** Admins: every course. Teachers: files of their own course only. */
class CourseMaterialPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin || $this->isAssignedTeacher($user);
    }

    public function view(Authenticatable $user, CourseMaterial $material): bool
    {
        return $user instanceof Admin
            || ($this->isAssignedTeacher($user) && $material->course_id === $user->course_id);
    }

    public function create(Authenticatable $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(Authenticatable $user, CourseMaterial $material): bool
    {
        return $this->view($user, $material);
    }

    public function delete(Authenticatable $user, CourseMaterial $material): bool
    {
        return $this->view($user, $material);
    }

    public function deleteAny(Authenticatable $user): bool
    {
        return $this->viewAny($user);
    }

    private function isAssignedTeacher(Authenticatable $user): bool
    {
        return $user instanceof Teacher && $user->is_active && $user->course_id !== null;
    }
}
