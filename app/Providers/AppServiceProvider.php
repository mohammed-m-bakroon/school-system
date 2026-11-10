<?php

namespace App\Providers;

use App\Models\Admin;
use App\Services\ContactService;
use App\Services\Contracts\ContactServiceInterface;
use App\Services\Contracts\CourseCatalogServiceInterface;
use App\Services\Contracts\EnrollmentServiceInterface;
use App\Services\Contracts\LectureServiceInterface;
use App\Services\Contracts\StudentAccountServiceInterface;
use App\Services\CourseCatalogService;
use App\Services\EnrollmentService;
use App\Services\LectureService;
use App\Services\StudentAccountService;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EnrollmentServiceInterface::class, EnrollmentService::class);
        $this->app->bind(StudentAccountServiceInterface::class, StudentAccountService::class);
        $this->app->bind(ContactServiceInterface::class, ContactService::class);
        $this->app->bind(LectureServiceInterface::class, LectureService::class);
        $this->app->bind(CourseCatalogServiceInterface::class, CourseCatalogService::class);
    }

    public function boot(): void
    {
        RateLimiter::for('student-login', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('student-register', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('student-password', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return [
                Limit::perMinute(3)->by('email:'.$email),
                Limit::perMinute(10)->by('ip:'.$request->ip()),
            ];
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(8)->by($request->ip());
        });

        RateLimiter::for('enroll', function (Request $request) {
            $studentId = $request->user('student')?->id;

            return Limit::perMinute(20)->by($studentId ? 'student:'.$studentId : $request->ip());
        });

        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof Admin) {
                $event->user->forceFill(['last_login_at' => now()])->save();
            }
        });
    }
}
