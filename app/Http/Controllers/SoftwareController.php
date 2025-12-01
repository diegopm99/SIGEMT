<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\Software;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SoftwareController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $data = Software::with('tipo')->get();
            return $this->successResponse('Software obtenidos correctamente', $data);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function indexWithTrashed(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Software::withTrashed()->with('tipo')->get();
                return $this->successResponse('Software obtenidos correctamente', $data);
            }
            return view('admin.software.index');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function findByBien($id)
    {
        try {
            $bien = Bien::with(['software.tipo'])->find($id);
            $software = $bien->software;
            return $this->successResponse('Software obtenidos correctamente', $software);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener los software del bien.', 500, $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom_soft' => 'required|unique:ust_software,nom_soft',
            ], [
                'nom_soft.unique' => 'El software ya se encuentra registrado'
            ]);
            Software::create($request->only(['id_tipo', 'nom_soft', 'fabricante', 'version']));
            return $this->successResponse('Software registrado correctamente');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first();
            return $this->errorResponse($firstError, 200);
        } catch (\Throwable $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'nom_soft' => [
                    'required',
                    Rule::unique('ust_software', 'nom_soft')->ignore($request->id_soft, 'id_soft')
                ]
            ], [
                'nom_soft.unique' => 'El software ya se ecuentra registrado',
            ]);
            $software = Software::findOrFail($request['id_soft']);
            $software->update($request->only('id_tipo', 'nom_soft', 'fabricante', 'version'));
            return $this->successResponse('Datos actualizados correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            Software::find($id)->delete();
            return $this->successResponse('Registro eliminado correctamente');
        } catch (\Throwable $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            Software::withTrashed()->find($id)->restore();
            return $this->successResponse('Registro restaurado correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }
}
