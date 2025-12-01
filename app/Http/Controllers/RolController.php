<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class RolController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $data = Rol::all();
            return $this->successResponse('Roles obtenidos con éxito', $data);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }
}
