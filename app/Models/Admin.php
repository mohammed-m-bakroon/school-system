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
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\ValidationException;

class Admin extends Authenticatable implements CanResetPasswordContract, FilamentUser
{
    use CanResetPassword, HasFactory, HasPublicPhoto, LowercasesEmail, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'gender',
        'photo',
        'is_active',
        'last_login_at',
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
            'last_login_at' => 'datetime',
            'gender' => Gender::class,
        ];
    }

    /**
     * Never allow the school to be left without an active admin, whatever
     * path the change comes from (panel, bulk action, tinker, seeder).
     */
    protected static function booted(): void
    {
        static::updating(function (Admin $admin): void {
            if ($admin->isDirty('is_active') && ! $admin->is_active && ! $admin->otherActiveAdminExists()) {
                throw ValidationException::withMessages([
                    'is_active' => 'At least one active admin is required.',
                ]);
            }
        });

        static::deleting(function (Admin $admin): void {
            if ($admin->getOriginal('is_active') && ! $admin->otherActiveAdminExists()) {
                throw ValidationException::withMessages([
                    'is_active' => 'The last active admin cannot be deleted.',
                ]);
            }
        });
    }

    public function otherActiveAdminExists(): bool
    {
        return static::query()
            ->where('is_active', true)
            ->whereKeyNot($this->getKey())
            ->exists();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->is_active;
    }
}
