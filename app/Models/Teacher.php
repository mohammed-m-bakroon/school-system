<?php

namespace App\Models;

use App\Enums\Gender;
use App\Models\Concerns\HasPublicPhoto;
use App\Models\Concerns\LowercasesEmail;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class Teacher extends Authenticatable implements CanResetPasswordContract, FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery, HasTenants
{
    use CanResetPassword, HasFactory, HasPublicPhoto, InteractsWithAppAuthentication, InteractsWithAppAuthenticationRecovery, LowercasesEmail, Notifiable;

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

    protected $fillable = [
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

    /** Active teachers with at least one course; the panel always works inside a course. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'teacher' && $this->is_active && $this->courses()->exists();
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class)->withTimestamps();
    }

    public function teaches(?int $courseId): bool
    {
        return $courseId !== null && $this->courses()->whereKey($courseId)->exists();
    }

    /** The courses in the teacher panel's course switcher. */
    public function getTenants(Panel $panel): Collection
    {
        return $this->courses()->orderBy('title')->get();
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $tenant instanceof Course && $this->teaches($tenant->getKey());
    }
}
