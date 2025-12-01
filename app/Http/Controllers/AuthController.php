<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    use ApiResponse;

    public function login(Request $request)
    {
        try {
            $credentials = $request->only('username', 'password');
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                $user = Auth::user();
                if ($user->roles->contains('nombre', 'Administrador')) {
                    return $this->successResponse('Bienvenido', ['redirect' => route('admin.dashboard.index')]);
                }
                if ($user->roles->contains('nombre', 'Usuario')) {
                    return $this->successResponse('Bienvenido', ['redirect' => url('/user/app')]);
                }
                return $this->errorResponse('No tienes permisos asignados', 403);
            }
            return $this->errorResponse('Credenciales incorrectas', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
