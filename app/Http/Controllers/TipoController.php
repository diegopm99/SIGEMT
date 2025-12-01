<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipoController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Tipo::withTrashed()
                ->with('categoria')
                ->orderBy('id_tipo', 'asc')
                ->get();
            return $this->successResponse('Tipos encontrados con éxito', $data);
        }
        return view('admin.tipos.index');
    }

    public function find($id)
    {
        try {
            $data = Tipo::where('id_cat', $id)
                ->orderBy('nom_tipo', 'asc')
                ->get();
            return $this->successResponse('Tipos encontrados correctamente', $data);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function getTiposComponentes()
    {
        try {
            $data = Tipo::whereHas(
                'categoria',
                function ($query) {
                    $query->whereRaw('LOWER(nom_cat) LIKE ?', ['%componente%']);
                }
            )->orderBy('nom_tipo', 'asc')
                ->get();
            return $this->successResponse('Tipos de componentes encontrados exitosamente', $data);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function getTiposFiltrados()
    {
        try {
            $data = Tipo::whereHas(
                'categoria',
                function ($query) {
                    $query->whereRaw('LOWER(nom_cat) NOT LIKE ?', ['%componente%'])
                    ->whereRaw('LOWER(nom_cat) NOT LIKE ?', ['%software%']);
                }
            )->orderBy('nom_tipo', 'asc')
                ->get();
            return $this->successResponse('Tipos de componentes encontrados exitosamente', $data);
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function tiposSoftware()
    {
        try {
            $data = Tipo::whereHas(
                'categoria',
                function ($query) {
                    $query->whereRaw('LOWER(nom_cat) LIKE ?', ['%software%']);
                }
            )->orderBy('nom_tipo', 'asc')
                ->get();
            return $this->successResponse('Tipos de software encontrados correctamente', $data);
        } catch (\Exception $e) {
            return $this->errorResponse('Tipos de software encontrados correctamente', 500, $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_cat' => 'required',
                'nom_tipo' => 'required|unique:ust_tipos,nom_tipo',
                'descripcion' => 'required',
            ], [
                'nom_tipo.unique'    => 'Ya existe un tipo con ese nombre',
            ]);
            Tipo::create([
                'id_cat' => $request['id_cat'],
                'nom_tipo'    => $request['nom_tipo'],
                'descripcion' => $request['descripcion']
            ]);
            return $this->successResponse('Tipo registrado con éxito');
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
            $request->validate(
                [
                    'nom_tipo' => [
                        'required',
                        Rule::unique('ust_tipos', 'nom_tipo')->ignore($request->id_tipo, 'id_tipo')
                    ]
                ],
                [
                    'nom_tipo.unique' => 'El nombre del tipo ya existe',
                ]
            );
            $tipo = Tipo::findOrFail($request['id_tipo']);
            $tipo->update($request->only('id_cat', 'nom_tipo', 'descripcion'));
            return $this->successResponse('Datos actualizados con éxito');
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
            Tipo::find($id)->delete();
            return $this->successResponse('Datos eliminados correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function restore($id)
    {
        try {
            Tipo::withTrashed()->find($id)->restore();
            return $this->successResponse('Datos restaurados correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }
}
