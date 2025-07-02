<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */

    public function handle(Request $request, Closure $next, $roleIds)
    {
        if (!auth()->check()) {
            abort(403, 'No autenticado');
        }

        $user = auth()->user();

        // Lista de IDs permitidos desde la ruta: role:1|2|3
        $allowedIds = explode('|', $roleIds);

        // Obtener los IDs de roles del usuario desde la relación many-to-many
        $userRoleIds = $user->roles->pluck('id')->map(fn($id) => (string) $id)->toArray();

        // Si el usuario no tiene ninguno de los roles permitidos, bloquear
        if (!array_intersect($allowedIds, $userRoleIds)) {
            abort(403, 'No autorizado');
        }

        return $next($request);
    }

}