<?php

namespace App\Policies;

use App\Models\Admin;
use Illuminate\Contracts\Auth\Authenticatable;

class AdminPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function view(Authenticatable $user, Admin $admin): bool
    {
        return $user instanceof Admin;
    }

    public function create(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function update(Authenticatable $user, Admin $admin): bool
    {
        return $user instanceof Admin;
    }

    public function delete(Authenticatable $user, Admin $admin): bool
    {
        return $user instanceof Admin && $user->isNot($admin);
    }
}
