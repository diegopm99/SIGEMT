<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->roles->contains('nombre', 'Administrador')) {
                return redirect()->route('admin.dashboard.index');
            }
            if ($user->roles->contains('nombre', 'Usuario')) {
                return redirect()->route('user.app');
            }
            Auth::logout();
            return redirect()->route('login')->withErrors('No tienes permisos asignados');
        }
        return $next($request);
    }
}
