<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = User::withTrashed()->with('roles')->get();
                return $this->successResponse('Usuarios obtenidos con éxito', $data);
            }
            return view('admin.usuarios.index');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|unique:ust_users,username',
                'email' => 'required|unique:ust_users,email',
            ], [
                'username.unique' => 'El nombre de usuario ya existe',
                'email.unique'    => 'El correo electrónico ya está registrado',
            ]);
            $usuario = User::create([
                'username' => $request['username'],
                'email'    => $request['email'],
                'password' => bcrypt($request['password'])
            ]);
            $usuario->roles()->sync($request['roles']);
            return $this->successResponse('Usuario registrado con éxito');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first();
            return $this->errorResponse($firstError, 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'username' => [
                    'required',
                    Rule::unique('ust_users', 'username')->ignore($request->id_user, 'id_user')
                ],
                'email' => [
                    'required',
                    Rule::unique('ust_users', 'email')->ignore($request->id_user, 'id_user')
                ],
            ], [
                'username.unique' => 'El nombre de usuario ya existe',
                'email.unique'    => 'El correo electrónico ya está registrado',
            ]);
            $usuario = User::findOrFail($request['id_user']);
            $usuario->username = $request->username;
            $usuario->email = $request->email;
            if ($request->filled('password')) {
                $usuario->password = bcrypt($request->password);
            }
            $usuario->save();
            $usuario->roles()->sync($request->roles);
            return $this->successResponse('Usuario actualizdo con éxito');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first();
            return $this->errorResponse($firstError, 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            User::find($id)->delete();
            return $this->successResponse('Usuario eliminado correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            User::withTrashed()->find($id)->restore();
            return $this->successResponse('Usuario restaurado correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }
}
