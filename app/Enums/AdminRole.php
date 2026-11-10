<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AdminRole: string implements HasLabel
{
    /** Full access, including managing other admin accounts. */
    case SuperAdmin = 'super_admin';

    /** Day-to-day school management; cannot see or change admin accounts. */
    case Staff = 'staff';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super admin',
            self::Staff => 'Staff',
        };
    }
}
