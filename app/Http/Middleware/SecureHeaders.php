<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (app()->environment('production') && $this->isHtmlResponse($response)) {
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('X-Frame-Options', 'DENY');
            $response->headers->set('X-XSS-Protection', '1; mode=block');
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->headers->set('Strict-Transport-Security', 'max-age=63072000; includeSubDomains; preload');
            $response->headers->set('Permissions-Policy', "geolocation=(), microphone=(), camera=()");
            $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

            $response->headers->remove('X-Powered-By');
        }

        return $response;
    }

    private function isHtmlResponse(Response $response): bool
    {
        return str_contains($response->headers->get('Content-Type'), 'text/html');
    }


}
