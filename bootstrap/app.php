<?php

use App\Exceptions\SchoolException;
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
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (SchoolException $exception, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => $exception->getMessage(),
                ], $exception->status);
            }

            return null;
        });
    })->create();
