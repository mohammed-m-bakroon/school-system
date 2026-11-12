<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Announcement;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

/** Admins: any course or the whole school. Teachers: their own course only. */
class AnnouncementPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin || $this->isAssignedTeacher($user);
    }

    public function view(Authenticatable $user, Announcement $announcement): bool
    {
        return $user instanceof Admin
            || ($this->isAssignedTeacher($user) && $announcement->course_id === $user->course_id);
    }

    public function create(Authenticatable $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(Authenticatable $user, Announcement $announcement): bool
    {
        return $this->view($user, $announcement);
    }

    public function delete(Authenticatable $user, Announcement $announcement): bool
    {
        return $this->view($user, $announcement);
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
