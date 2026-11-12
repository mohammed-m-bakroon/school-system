<?php

use App\Exceptions\SchoolException;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Reject requests whose Host header is not APP_URL's host (or a subdomain),
        // so links in emails (password reset, verification) cannot be pointed
        // at an attacker's site. Laravel skips this check in local and tests.
        $middleware->trustHosts();
        // There is no Laravel `login` route: guests go to the React sign-in page
        // (API calls still get a JSON 401; Filament panels use their own login).
        $middleware->redirectGuestsTo('/login');
        $middleware->statefulApi();
        // API messages in the student site's language (Accept-Language).
        $middleware->api(prepend: [\App\Http\Middleware\SetLocaleFromHeader::class]);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Messages are written in English and translated here (lang/ar.json),
        // so every service and policy message reaches students in their language.
        $exceptions->render(function (SchoolException $exception, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => __($exception->getMessage()),
                ], $exception->status);
            }

            return null;
        });

        $exceptions->render(function (AuthorizationException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => __($exception->getMessage() ?: 'This action is unauthorized.'),
                ], $exception->status() ?? 403);
            }

            return null;
        });

        $exceptions->render(function (HttpException $exception, Request $request) {
            if ($request->is('api/*') && $exception->getMessage() !== '') {
                return response()->json([
                    'message' => __($exception->getMessage()),
                ], $exception->getStatusCode(), $exception->getHeaders());
            }

            return null;
        });
    })->create();
