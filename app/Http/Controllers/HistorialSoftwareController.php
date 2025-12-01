<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\HistorialSoftware;
use App\Models\Software;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistorialSoftwareController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            if ($request->otros_software) {
                Bien::where('id_bien', $request->id_bien)->update([
                    'otros_software' => $request->otros_software
                ]);
            }
            if ($request->softwares) {
                $softwareList = $request->softwares;
                $softwareActual = HistorialSoftware::with('software.tipo')
                    ->where('id_bien', $request->id_bien)
                    ->whereNull('fecha_fin')
                    ->get();
                foreach ($softwareList as $id_soft) {
                    $softwareNuevo = Software::with('tipo')->find($id_soft);
                    $tipoNuevo = $softwareNuevo->tipo->id_tipo;
                    $registrado = false;
                    foreach ($softwareActual as $historial) {
                        $tipoActual = $historial->software->tipo->id_tipo ?? null;
                        if ($tipoActual === $tipoNuevo) {
                            $historial->update([
                                'fecha_fin' => now()
                            ]);
                            HistorialSoftware::create([
                                'id_bien' => $request->id_bien,
                                'id_soft' => $id_soft,
                                'fecha_inicio' => now()
                            ]);
                            $registrado = true;
                            break;
                        }
                    }
                    if (!$registrado) {
                        HistorialSoftware::create([
                            'id_bien' => $request->id_bien,
                            'id_soft' => $id_soft,
                            'fecha_inicio' => now()
                        ]);
                    }
                }
            }
            DB::commit();
            $bien = Bien::with(['software' => function ($query) {
                $query->with('tipo')
                    ->wherePivotNull('fecha_fin');
            }])->find($request->id_bien);
            return response()->json([
                'status' => 'success',
                'message' => 'Software registrado correctamente',
                'bien' => $bien
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Ocurrió un error al registrar el software.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
