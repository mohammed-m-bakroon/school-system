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
        return $panel->getId() === 'teacher' && $this->is_active && $this->hasCourses();
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class)->withTimestamps();
    }

    /**
     * The ids of the courses this teacher teaches, read once per request.
     * The panel checks this for every table row and button (policies), so
     * asking the database each time made pages slower the more rows they had.
     *
     * @return list<int>
     */
    public function courseIds(): array
    {
        $read = fn (): array => $this->courses()->pluck('courses.id')->map(fn ($id) => (int) $id)->all();

        // Kept on the current web request, so the next request reads it fresh.
        // Commands and queue workers have no real request: always read.
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return $read();
        }

        $attributes = request()->attributes;
        $key = 'teacher-course-ids.'.$this->getKey();

        if (! $attributes->has($key)) {
            $attributes->set($key, $read());
        }

        return $attributes->get($key);
    }

    public function hasCourses(): bool
    {
        return $this->courseIds() !== [];
    }

    public function teaches(?int $courseId): bool
    {
        return $courseId !== null && in_array($courseId, $this->courseIds(), true);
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
