<?php

namespace App\Models\Concerns;

use App\Models\Admin;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait LowercasesEmail
{
    protected static function bootLowercasesEmail(): void
    {
        static::saving(function (self $model): void {
            if (! is_string($model->email) || $model->email === '') {
                return;
            }

            $model->email = Str::lower($model->email);

            $taken = collect([Admin::class, Teacher::class, Student::class])->contains(
                function (string $class) use ($model): bool {
                    $query = $class::query()->where('email', $model->email);

                    if ($model instanceof $class && $model->exists) {
                        $query->whereKeyNot($model->getKey());
                    }

                    return $query->exists();
                }
            );

            if ($taken) {
                throw ValidationException::withMessages([
                    'email' => 'This email is already used by another account.',
                ]);
            }
        });
    }
}
