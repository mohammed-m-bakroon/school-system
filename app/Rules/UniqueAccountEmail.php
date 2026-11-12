<?php

namespace App\Rules;

use App\Models\Admin;
use App\Models\Student;
use App\Models\Teacher;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class UniqueAccountEmail implements ValidationRule
{
    public function __construct(private readonly ?string $ignoreEmail = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        $email = Str::lower($value);

        if ($this->ignoreEmail !== null && Str::lower($this->ignoreEmail) === $email) {
            return;
        }

        $taken = Admin::query()->where('email', $email)->exists()
            || Teacher::query()->where('email', $email)->exists()
            || Student::query()->where('email', $email)->exists();

        if ($taken) {
            $fail(__('This email is already used by another account.'));
        }
    }
}
