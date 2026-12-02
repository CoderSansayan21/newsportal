<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp_nonce', $nonce);
        Vite::useCspNonce($nonce);
        $local = app()->environment(['local', 'testing']);
        $productionSecure = $request->isSecure() && app()->isProduction();
        $vite = $local ? ' http://127.0.0.1:5173 ws://127.0.0.1:5173' : '';
        $upgradeInsecureRequests = $productionSecure ? ' upgrade-insecure-requests' : '';
        $csp = "default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; script-src 'self' 'nonce-{$nonce}' https://www.googletagmanager.com https://www.google-analytics.com https://www.recaptcha.net https://www.google.com/recaptcha/{$vite}; style-src 'self' 'unsafe-inline' https://fonts.bunny.net; img-src 'self' data: https://picsum.photos https://fastly.picsum.photos https://images.unsplash.com https://*.googleusercontent.com https://i.ytimg.com; font-src 'self' https://fonts.bunny.net; connect-src 'self' https://www.google-analytics.com https://www.recaptcha.net https://www.google.com{$vite}; frame-src 'self' https://www.youtube-nocookie.com https://www.recaptcha.net https://www.google.com/recaptcha/; form-action 'self';{$upgradeInsecureRequests}";

        $response = $next($request);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Content-Security-Policy', $csp);

        if ($productionSecure) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
