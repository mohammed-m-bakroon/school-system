<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\CourseMaterial;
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
use Illuminate\Support\Facades\URL;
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
        // Panel file uploads go through Livewire, which allows 12 MB and 5 minutes
        // by default: too little for a course book on a slow connection.
        config([
            'livewire.temporary_file_upload.rules' => ['required', 'file', 'max:'.CourseMaterial::maxKilobytes()],
            'livewire.temporary_file_upload.max_upload_time' => 30,
        ]);

        // In production every generated link (password reset, email verification,
        // Filament's signed URLs) uses APP_URL, whatever Host the request sent.
        if ($this->app->isProduction()) {
            URL::forceRootUrl(config('app.url'));

            if (str_starts_with((string) config('app.url'), 'https://')) {
                URL::forceScheme('https');
            }
        }

        RateLimiter::for('student-login', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return [
                // One person mistyping their password.
                Limit::perMinute(5)->by('pair:'.$email.'|'.$request->ip()),
                // One IP trying a common password against many accounts.
                Limit::perMinute(20)->by('ip:'.$request->ip()),
                // Many IPs (a botnet) hammering one account.
                Limit::perHour(30)->by('email:'.$email),
            ];
        });

        RateLimiter::for('student-register', function (Request $request) {
            // Registration answers "email already used", so keep it slow enough
            // that it cannot be used to sweep a list of staff emails.
            return [
                Limit::perMinute(5)->by('minute:'.$request->ip()),
                Limit::perHour(20)->by('hour:'.$request->ip()),
            ];
        });

        RateLimiter::for('quiz', function (Request $request) {
            return Limit::perMinute(20)->by('student:'.($request->user('student')?->id ?? $request->ip()));
        });

        RateLimiter::for('assignments', function (Request $request) {
            // Each upload is up to 10 MB; a student retrying on a weak connection needs a few.
            return Limit::perHour(30)->by('student:'.($request->user('student')?->id ?? $request->ip()));
        });

        RateLimiter::for('payments', function (Request $request) {
            return Limit::perHour(10)->by('student:'.($request->user('student')?->id ?? $request->ip()));
        });

        RateLimiter::for('lecture-playback', function (Request $request) {
            // Each play request costs a VdoCipher API call; a real student
            // presses play a few times a minute at most.
            return Limit::perMinute(20)->by('student:'.($request->user('student')?->id ?? $request->ip()));
        });

        RateLimiter::for('lecture-watch', function (Request $request) {
            // The player reports every 15 seconds and on pause.
            return Limit::perMinute(30)->by('student:'.($request->user('student')?->id ?? $request->ip()));
        });

        RateLimiter::for('chat-read', function (Request $request) {
            // An open chat polls every 3 seconds (20 a minute); leave room for
            // switching between conversations.
            return Limit::perMinute(60)->by('student:'.($request->user('student')?->id ?? $request->ip()));
        });

        RateLimiter::for('chat-send', function (Request $request) {
            return Limit::perMinute(20)->by('student:'.($request->user('student')?->id ?? $request->ip()));
        });

        RateLimiter::for('video-upload-chunks', function (Request $request) {
            // 5 MB pieces: 240 a minute is far more than any connection sends.
            $user = $request->user('admin') ?? $request->user('teacher');

            return Limit::perMinute(240)->by($user ? $user::class.':'.$user->getKey() : $request->ip());
        });

        RateLimiter::for('video-upload-start', function (Request $request) {
            // Starting or finishing an upload creates a video on VdoCipher.
            $user = $request->user('admin') ?? $request->user('teacher');

            return Limit::perMinute(10)->by($user ? $user::class.':'.$user->getKey() : $request->ip());
        });

        RateLimiter::for('student-verification', function (Request $request) {
            return Limit::perMinute(6)->by('student:'.($request->user('student')?->id ?? $request->ip()));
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
