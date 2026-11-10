<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

class TeacherPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function view(Authenticatable $user, Teacher $teacher): bool
    {
        return $user instanceof Admin;
    }

    public function create(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function update(Authenticatable $user, Teacher $teacher): bool
    {
        return $user instanceof Admin || ($user instanceof Teacher && $user->is($teacher));
    }

    public function delete(Authenticatable $user, Teacher $teacher): bool
    {
        return $user instanceof Admin;
    }

    /** Clearing someone's two-factor login is sensitive, so only super admins may do it. */
    public function resetTwoFactor(Authenticatable $user, Teacher $teacher): bool
    {
        return $user instanceof Admin && $user->isActiveSuperAdmin();
    }
}
