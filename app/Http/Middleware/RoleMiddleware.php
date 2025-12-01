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
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = auth()->user();

        if (!$user) {
            abort(401, 'No autenticado.');
        }

        $hasRole = $user->roles->pluck('nombre')->intersect($roles)->isNotEmpty();

        if (!$hasRole) {
            abort(403, 'No tienes permiso para acceder.');
        }

        return $next($request);
    }
}
