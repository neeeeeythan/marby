<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security headers for every response.
 *
 * Public pages get a strict Content-Security-Policy with a per-request nonce for inline scripts.
 * The admin (Filament/Livewire) gets a looser script policy because Filament injects its own
 * inline scripts, plus a noindex header so search engines never list it.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next, string $area = 'public'): Response
    {
        if ($area === 'public') {
            Vite::useCspNonce();
        }

        /** @var Response $response */
        $response = $next($request);

        $headers = $response->headers;
        $headers->remove('X-Powered-By');
        header_remove('X-Powered-By');

        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), browsing-topics=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request->isSecure() && app()->isProduction()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($area === 'admin') {
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        // While `npm run dev` is running, the Vite dev server serves scripts from another port: skip CSP.
        if (! Vite::isRunningHot() && ! $headers->has('Content-Security-Policy')) {
            $headers->set('Content-Security-Policy', $this->policy($area, $request));
        }

        return $response;
    }

    private function policy(string $area, Request $request): string
    {
        $scripts = $area === 'admin'
            ? "'self' 'unsafe-inline' 'unsafe-eval'"
            : "'self' 'nonce-".Vite::cspNonce()."' 'unsafe-eval'"; // Alpine.js evaluates x-* expressions

        $directives = [
            "default-src 'self'",
            "script-src {$scripts}",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob:",
            "font-src 'self' data:",
            "connect-src 'self'",
            'frame-src https://www.google.com https://maps.google.com',
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ];

        if ($request->isSecure()) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}
