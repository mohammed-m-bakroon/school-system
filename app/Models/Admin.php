<?php

namespace App\Models;

use App\Enums\AdminRole;
use App\Enums\Gender;
use App\Models\Concerns\HasPublicPhoto;
use App\Models\Concerns\LowercasesEmail;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\ValidationException;

class Admin extends Authenticatable implements CanResetPasswordContract, FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery
{
    use CanResetPassword, HasFactory, HasPublicPhoto, InteractsWithAppAuthentication, InteractsWithAppAuthenticationRecovery, LowercasesEmail, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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

    protected $attributes = [
        'role' => 'staff',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => AdminRole::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'gender' => Gender::class,
        ];
    }

    /**
     * Never allow the school to be left without an active super admin, whatever
     * path the change comes from (panel, bulk action, tinker, seeder).
     */
    protected static function booted(): void
    {
        static::updating(function (Admin $admin): void {
            $wasActiveSuperAdmin = $admin->getOriginal('is_active')
                && $admin->getOriginal('role') === AdminRole::SuperAdmin;

            if ($wasActiveSuperAdmin && ! $admin->isActiveSuperAdmin() && ! $admin->otherActiveSuperAdminExists()) {
                throw ValidationException::withMessages([
                    'is_active' => 'At least one active super admin is required.',
                ]);
            }
        });

        static::deleting(function (Admin $admin): void {
            $wasActiveSuperAdmin = $admin->getOriginal('is_active')
                && $admin->getOriginal('role') === AdminRole::SuperAdmin;

            if ($wasActiveSuperAdmin && ! $admin->otherActiveSuperAdminExists()) {
                throw ValidationException::withMessages([
                    'is_active' => 'The last active super admin cannot be deleted.',
                ]);
            }
        });
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === AdminRole::SuperAdmin;
    }

    public function isActiveSuperAdmin(): bool
    {
        return $this->is_active && $this->isSuperAdmin();
    }

    public function otherActiveSuperAdminExists(): bool
    {
        return static::query()
            ->where('is_active', true)
            ->where('role', AdminRole::SuperAdmin)
            ->whereKeyNot($this->getKey())
            ->exists();
    }

    public function hasTwoFactorEnabled(): bool
    {
        return filled($this->app_authentication_secret);
    }

    public function resetTwoFactor(): void
    {
        $this->forceFill([
            'app_authentication_secret' => null,
            'app_authentication_recovery_codes' => null,
        ])->save();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->is_active;
    }
}
