<?php

namespace App\Policies;

use App\Models\Admin;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Only super admins can see or manage admin accounts. Staff admins manage
 * the school (students, teachers, courses, lectures, messages) and their own
 * profile, but never other admins.
 */
class AdminPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $this->isSuperAdmin($user);
    }

    public function view(Authenticatable $user, Admin $admin): bool
    {
        return $this->isSuperAdmin($user);
    }

    public function create(Authenticatable $user): bool
    {
        return $this->isSuperAdmin($user);
    }

    public function update(Authenticatable $user, Admin $admin): bool
    {
        return $this->isSuperAdmin($user);
    }

    public function delete(Authenticatable $user, Admin $admin): bool
    {
        return $this->isSuperAdmin($user) && $user->isNot($admin);
    }

    public function resetTwoFactor(Authenticatable $user, Admin $admin): bool
    {
        return $this->isSuperAdmin($user) && $user->isNot($admin);
    }

    private function isSuperAdmin(Authenticatable $user): bool
    {
        return $user instanceof Admin && $user->isActiveSuperAdmin();
    }
}
