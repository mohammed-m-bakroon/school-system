<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Payment;
use Illuminate\Contracts\Auth\Authenticatable;

/** Payments are handled by admins only; teachers never see them. */
class PaymentPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function view(Authenticatable $user, Payment $payment): bool
    {
        return $user instanceof Admin;
    }

    /** Created by students (API) or by the "Record payment" action, not a form. */
    public function create(Authenticatable $user): bool
    {
        return false;
    }

    /** Changed only through Approve / Reject, so the history stays honest. */
    public function update(Authenticatable $user, Payment $payment): bool
    {
        return false;
    }

    public function delete(Authenticatable $user, Payment $payment): bool
    {
        return $user instanceof Admin && $user->isSuperAdmin();
    }

    public function deleteAny(Authenticatable $user): bool
    {
        return $user instanceof Admin && $user->isSuperAdmin();
    }
}
