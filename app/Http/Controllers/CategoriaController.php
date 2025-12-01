<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Categoria::withTrashed()->get();
                return $this->successResponse('Categorías encontradas exitosamente', $data);
            }
            return view('admin.categorias.index');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor');
        }
    }

    public function getCategoriasSinComponentes()
    {
        try {
            $data = Categoria::whereRaw("LOWER(nom_cat) NOT LIKE ?", ['%componentes%'])
                ->orderBy('nom_cat', 'asc')
                ->get();
            return $this->successResponse('Categorías encontradas exitosamente', $data);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom_cat' => 'required|unique:ust_categorias,nom_cat',
            ], [
                'nom_cat.unique' => 'El nombre de la categoría ya existe'
            ]);
            Categoria::create($request->only(['nom_cat', 'descripcion']));
            return $this->successResponse('Categoría registrada correctamente');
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
                'nom_cat' => [
                    'required',
                    Rule::unique('ust_categorias', 'nom_cat')->ignore($request->id_cat, 'id_cat')
                ],
                'descripcion' => [
                    'required',
                ],
            ], [
                'nom_cat.unique' => 'El nombre de la categoría ya existe',
            ]);
            $categoria = Categoria::findOrFail($request['id_cat']);
            $categoria->update($request->only('nom_cat', 'descripcion'));
            return $this->successResponse('Datos actualizados correctamente');
        } catch (\Throwable $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            Categoria::find($id)->delete();
            return $this->successResponse('Categoría eliminada correctamente');
        } catch (\Throwable $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            Categoria::withTrashed()->find($id)->restore();
            return $this->successResponse('Categoría restaurada correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }
}
