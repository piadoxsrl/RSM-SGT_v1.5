<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ContentSecurityPolicy
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        //return $next($request);
        //$csp_nonce = base64_encode(random_bytes(16));
        //view()->share('csp_nonce', $csp_nonce);
        $response = $next($request);
        $response->headers->set('Content-Security-Policy', "block-all-mixed-content; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.google.com/ https://code.jquery.com https://cdn.datatables.net https://cdn.jsdelivr.net https://www.highcharts.com https://unpkg.com; object-src 'self';");
        return $response;
    }
}
