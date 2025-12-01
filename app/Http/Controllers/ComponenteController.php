<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\Componente;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ComponenteController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Componente::with(['tipo', 'marca'])->get();
            return response()->json(['data' => $data]);
        }
        return view('admin.componentes.index');
    }

    public function update(Request $request)
    {
        $componente = Componente::findOrFail($request->id_componente);
        $componente->update($request->only('id_tipo', 'id_marca', 'capacidad', 'modelo', 'num_serie', 'otros'));
        return response()->json(['success' => true]);
    }

    public function storeMultiple(Request $request)
    {
        foreach ($request->componentes as $data) {
            $componente = Componente::create([
                'id_tipo' => $data['id_tipo'],
                'id_marca' => $data['id_marca'],
                'capacidad' => $data['capacidad'],
                'modelo' => $data['modelo'],
                'num_serie' => $data['num_serie'],
                'estado' => 'Instalado',
                'otros' => $data['otros'] ?? 'Sin características adicionales.'
            ]);
            // Relación en tabla pivot
            $componente->bienes()->attach($data['id_bien'], [
                'fecha_inicio' => now()
            ]);
        }
        return response()->json(['success' => true]);
    }

    public function findByBien($id)
    {
        try {
            $bien = Bien::with(['componentes.tipo', 'componentes.marca'])->find($id);
            $componentes = $bien->componentes;
            return $this->successResponse('Componentes obtenidos correctamente', $componentes);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener los componentes del bien.', 500, $e->getMessage());
        }
    }

    public function getInstalledByBien($id)
    {
        try {
            $componentes = Componente::with(['tipo', 'marca'])
                ->join('ust_bienes_componentes as bc', 'ust_componentes.id_componente', '=', 'bc.id_componente')
                ->where('bc.id_bien', $id)
                ->where('ust_componentes.estado', 'Instalado')
                ->orderBy('bc.fecha_inicio', 'desc')
                ->get([
                    'ust_componentes.*',
                    'bc.fecha_inicio',
                    'bc.fecha_fin',
                    'bc.observaciones'
                ]);

            return $this->successResponse('Componentes obtenidos correctamente', $componentes);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener los componentes del bien.', 500, $e->getMessage());
        }
    }


    public function listarExtraidos()
    {
        try {
            $componentes = Componente::where('estado', 'Operativo')
                ->with(['tipo', 'marca'])
                ->get();
            return $this->successResponse('Componentes extraídos obtenido con éxito', $componentes);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener los componentes extraídos');
        }
    }
}
