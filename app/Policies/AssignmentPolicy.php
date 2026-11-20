<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Assignment;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

/** Admins: every course. Teachers: assignments of the courses they teach. */
class AssignmentPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin || $this->isAssignedTeacher($user);
    }

    public function view(Authenticatable $user, Assignment $assignment): bool
    {
        return $user instanceof Admin
            || ($this->isAssignedTeacher($user) && $user->teaches($assignment->course_id));
    }

    public function create(Authenticatable $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(Authenticatable $user, Assignment $assignment): bool
    {
        return $this->view($user, $assignment);
    }

    public function delete(Authenticatable $user, Assignment $assignment): bool
    {
        return $this->view($user, $assignment);
    }

    public function deleteAny(Authenticatable $user): bool
    {
        return $this->viewAny($user);
    }

    private function isAssignedTeacher(Authenticatable $user): bool
    {
        return $user instanceof Teacher && $user->is_active && $user->courses()->exists();
    }
}
