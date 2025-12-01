<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MarcaController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $data = Marca::all();
            return $this->successResponse('Categorías encontradas correctamente', $data);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function indexWithTrashed(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Marca::withTrashed()->get();
                return $this->successResponse('Categorías encontradas correctamente', $data);
            }
            return view('admin.marcas.index');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom_marca' => 'required|unique:ust_marcas,nom_marca',
            ], [
                'nom_marca.unique' => 'El nombre de la marca ya existe'
            ]);
            Marca::create($request->only(['nom_marca']));
            return $this->successResponse('Marca registrada correctamente');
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
                'nom_marca' => [
                    'required',
                    Rule::unique('ust_marcas', 'nom_marca')->ignore($request->id_marca, 'id_marca')
                ]
            ], [
                'nom_cat.unique' => 'El nombre de la marca ya existe',
            ]);
            $marca = Marca::findOrFail($request['id_marca']);
            $marca->update($request->only('nom_marca'));
            return $this->successResponse('Datos actualizados correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            Marca::find($id)->delete();
            return $this->successResponse('Marca eliminada correctamente');
        } catch (\Throwable $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            Marca::withTrashed()->find($id)->restore();
            return $this->successResponse('Marca restaurada correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }
}
