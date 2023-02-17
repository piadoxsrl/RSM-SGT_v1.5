<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsuarioMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    /*public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && Auth::user()->role_id == 1 && Auth::user()->role_id == 0)
        {
            # code...
            //return $next($request);
            //return redirect('usersview');
        }
        else {
            # code...
            //abort(code:403);
            return $next($request);
        }
    }*/
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && Auth::user()->role_id == 1)
        {
            # code...
            return $next($request);
        }
        else {
            # code...
            abort(code:403);
        }
    }
}