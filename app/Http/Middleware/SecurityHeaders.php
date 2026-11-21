<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Sent on every response that has no policy of its own (API, Filament
     * panels). Filament and Livewire need inline and eval'd scripts, so this
     * does not restrict scripts. It blocks framing, plugins, <base> hijacking
     * and form posts to other sites.
     */
    public const BASELINE_POLICY = "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if (! $response->headers->has('Content-Security-Policy')) {
            $response->headers->set('Content-Security-Policy', self::BASELINE_POLICY);
        }

        // Only send HSTS over HTTPS; browsers ignore it on plain HTTP and it must
        // never be sent from a local http:// dev server.
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    /**
     * Strict policy for the React student site: only this origin's built
     * scripts may run. Fonts are served from this origin too, so the only
     * third parties are the lecture video players.
     */
    public static function studentSitePolicy(): string
    {
        $appOrigin = self::origin((string) config('app.url'));
        $self = trim("'self' {$appOrigin}");

        return implode('; ', [
            "default-src 'self'",
            // Player APIs, loaded only when a lecture video opens, so watch
            // progress can be read from the player.
            "script-src {$self} https://player.vdocipher.com https://www.youtube.com https://player.vimeo.com",
            "style-src {$self}",
            "font-src {$self}",
            // The offline service worker (public/sw.js).
            "worker-src 'self'",
            "img-src {$self} data: blob:",
            "connect-src {$self}",
            // Lecture players: VdoCipher (protected) and YouTube / Vimeo links.
            'frame-src https://player.vdocipher.com https://www.youtube-nocookie.com https://player.vimeo.com',
            self::BASELINE_POLICY,
        ]);
    }

    private static function origin(string $url): string
    {
        $parts = parse_url($url);

        if (empty($parts['scheme']) || empty($parts['host'])) {
            return '';
        }

        return $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
    }
}
