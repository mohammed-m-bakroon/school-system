<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The student site sends its language (Accept-Language: ar or en), so
 * validation and error messages come back in the language on screen.
 */
class SetLocaleFromHeader
{
    public const SUPPORTED = ['ar', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $preferred = $request->getPreferredLanguage(self::SUPPORTED);

        if ($preferred && $request->headers->has('Accept-Language')) {
            app()->setLocale($preferred);
        }

        return $next($request);
    }
}
