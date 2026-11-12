<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\PaymentMethod;
use Illuminate\Contracts\Auth\Authenticatable;

/** Admins manage payment methods; teachers never see them. */
class PaymentMethodPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function view(Authenticatable $user, PaymentMethod $method): bool
    {
        return $user instanceof Admin;
    }

    public function create(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function update(Authenticatable $user, PaymentMethod $method): bool
    {
        return $user instanceof Admin;
    }

    public function delete(Authenticatable $user, PaymentMethod $method): bool
    {
        return $user instanceof Admin;
    }

    public function reorder(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }
}
