<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\Estado;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BienController extends Controller
{

    use ApiResponse;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Bien::with(['tipo', 'marca'])->get();
            return response()->json(['data' => $data]);
        }
        return view('admin.bienes.index');
    }

    public function find($cod_pat)
    {
        $bien = Bien::with([
            'componentes' => function ($query) {
                $query->with(['tipo', 'marca'])
                    ->wherePivotNull('fecha_fin');
            },
            'software' => function ($query) {
                $query->with('tipo')
                    ->wherePivotNull('fecha_fin');
            },
            'entes' => function ($query) {
                $query->wherePivotNull('fecha_fin');
            },
            'dependencias' => function ($query) {
                $query->wherePivotNull('fecha_fin');
            },
            'tipo.categoria',
            'marca',
            'estado'
        ])
            ->where('codigo_pat', $cod_pat)
            ->first();
        if ($bien) {
            return response()->json([
                'status' => 'success',
                'bien' => $bien
            ]);
        }
        return response()->json([
            'status' => 'error',
            'message' => 'No se encontró el bien.',
        ]);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $uuid_pat = Str::uuid()->toString();
            $uuid_act = Str::uuid()->toString();
            $estado = Estado::where(
                ['nom_estado' => 'Operativo'],
                ['tipo_estado' => 'bien']
            )->first();
            $bien = Bien::create([
                'codigo_pat' => $request['cod-pat'],
                'cod_barras' => $request['cod-barras'],
                'descripcion' => $request['descripcion'],
                'id_tipo' => $request['tipo'],
                'id_marca' => $request['marca'],
                'modelo' => $request['modelo'],
                'num_serie' => $request['numserie'],
                'fecha_ingreso' => now(),
                'id_estado' => $estado->id_estado,
                'garantia' => (int) $request->boolean('garantia'),
                'fecha_alta' => $request['fecha_alta'],
            ]);
            if ($request->hasFile('imagen-bien')) {
                $file = $request->file('imagen-bien');
                $path = $file->store("bienes/{$bien->id}", 'public');
                $bien->update([
                    'img_route' => $path,
                    'img_name' => $file->getClientOriginalName(),
                    'img_type' => $file->getClientOriginalExtension()
                ]);
            }
            //Relacion con ente y dependencia patrimonial
            $bien->entes()->attach($request['entcodigo'], [
                'uejcodigo' => $request['entuejcodigo'],
                'fecha_inicio' => now(),
                'vinculo' => 'Asignación',
                'origen' => 'Oficial',
                'id_relacion' => $uuid_pat
            ]);
            $bien->dependencias()->attach($request['depcodigo'], [
                'uejcodigo' => $request['depuejcodigo'],
                'fecha_inicio' => now(),
                'origen' => 'Oficial',
                'ubic_fisica' => $request['ubicfisica'],
                'id_relacion' => $uuid_pat
            ]);
            if (!empty($request->input('entactual'))) {
                //Relacion con ente y dependencia actual
                $bien->entes()->attach($request['entactual'], [
                    'uejcodigo' => $request['entuejactual'],
                    'fecha_inicio' => now(),
                    'vinculo' => $request['vinculo'],
                    'origen' => 'Actual',
                    'observaciones' => $request['observaciones'],
                    'id_relacion' => $uuid_act
                ]);
                $bien->dependencias()->attach($request['depactual'], [
                    'uejcodigo' => $request['depuejactual'],
                    'fecha_inicio' => now(),
                    'origen' => 'Actual',
                    'ubic_fisica' => $request['ubicatual'],
                    'id_relacion' => $uuid_act
                ]);
            }
            DB::commit();
            return $this->successResponse('Bien registrado con éxito');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function vinculosActivos($id)
    {
        try {
            $bien = Bien::with([
                'entes' => function ($query) {
                    $query->wherePivotNull('fecha_fin');
                },
                'dependencias' => function ($query) {
                    $query->wherePivotNull('fecha_fin');
                }
            ])->where('id_bien', $id)->first();
            if (!$bien) {
                return $this->errorResponse('El bien no existe', 404);
            }
            return $this->successResponse('Se encontraron vínculos activos', [
                'entes' => $bien->entes,
                'dependencias' => $bien->dependencias
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500);
        }
    }
}
