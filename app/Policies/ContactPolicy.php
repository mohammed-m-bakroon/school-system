<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Contact;
use Illuminate\Contracts\Auth\Authenticatable;

class ContactPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function view(Authenticatable $user, Contact $contact): bool
    {
        return $user instanceof Admin;
    }

    public function create(Authenticatable $user): bool
    {
        return false;
    }

    public function update(Authenticatable $user, Contact $contact): bool
    {
        return $user instanceof Admin;
    }

    public function delete(Authenticatable $user, Contact $contact): bool
    {
        return $user instanceof Admin;
    }
}
