<?php

namespace App\Providers\Filament;

use App\Filament\Teacher\Widgets\LectureEngagement;
use App\Filament\Teacher\Widgets\TeacherOverview;
use App\Http\Controllers\VideoUploadController;
use App\Models\Course;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class TeacherPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('teacher')
            ->path('teacher')
            ->login()
            ->passwordReset()
            ->profile()
            ->authGuard('teacher')
            // A teacher can teach several courses; the panel shows one at a time,
            // chosen from the course switcher (URLs look like /teacher/{course}/...).
            ->tenant(Course::class)
            ->authPasswordBroker('teachers')
            // Optional for teachers: they can turn it on from their profile page.
            ->multiFactorAuthentication([
                AppAuthentication::make()->brandName('School Teacher')->recoverable(),
            ])
            ->brandName('Teacher')
            ->colors([
                'primary' => Color::hex('#8d6232'),
            ])
            ->discoverResources(in: app_path('Filament/Teacher/Resources'), for: 'App\Filament\Teacher\Resources')
            ->discoverPages(in: app_path('Filament/Teacher/Pages'), for: 'App\Filament\Teacher\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Teacher/Widgets'), for: 'App\Filament\Teacher\Widgets')
            ->widgets([
                TeacherOverview::class,
                LectureEngagement::class,
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            // Resumable lecture video uploads (behind this panel's login).
            ->authenticatedRoutes(fn () => VideoUploadController::routes());
    }
}
