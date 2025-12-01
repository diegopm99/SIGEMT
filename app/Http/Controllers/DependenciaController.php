<?php

namespace App\Http\Controllers;

use App\Models\Dependencia;

class DependenciaController extends Controller
{
    public function index()
    {
        $data = Dependencia::where('DEPESTADO', 1)
            ->orderBy('DEPDESC', 'asc')
            ->get();
        return response()->json($data);
    }
}
