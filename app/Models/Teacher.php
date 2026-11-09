<?php

namespace App\Models;

use App\Enums\Gender;
use App\Models\Concerns\HasPublicPhoto;
use App\Models\Concerns\LowercasesEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Teacher extends Authenticatable implements CanResetPasswordContract, FilamentUser
{
    use CanResetPassword, HasFactory, HasPublicPhoto, LowercasesEmail, Notifiable;

    protected $fillable = [
        'course_id',
        'name',
        'email',
        'password',
        'phone',
        'address',
        'age',
        'gender',
        'bio',
        'photo',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'age' => 'integer',
            'gender' => Gender::class,
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'teacher' && $this->is_active;
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
