<?php

namespace App\Enums;

enum CourseStatus: string
{
    case Soon = 'soon';
    case Active = 'active';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Soon => 'Starting soon',
            self::Active => 'Active',
            self::Expired => 'Expired',
        };
    }
}
