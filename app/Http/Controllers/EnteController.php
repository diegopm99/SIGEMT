<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\DependenciaBien;
use App\Models\Ente;
use App\Models\EnteBien;
use App\Models\Tecnico;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EnteController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $data = Ente::select(
            'entcodigo',
            'entpaterno',
            'entmaterno',
            'entnombres',
            'uejcodigo'
        )->where('perestado', 'A')
            ->where('persituacion', 'A')
            ->orderBy('entpaterno', 'asc')
            ->orderBy('entmaterno', 'asc')
            ->orderBy('entnombres', 'asc')
            ->get();
        return response()->json($data);
    }

    public function indexTecnicos()
    {
        $data = Tecnico::all();
        return response()->json($data);
    }

    public function storeVinculo(Request $request)
    {
        DB::beginTransaction();
        try {
            $uuid = Str::uuid()->toString();
            $bien = Bien::where('id_bien', $request['id_bien'])->first();
            $enteBien = EnteBien::where('id_bien', $request['id_bien'])
                ->where('origen', 'Actual')
                ->whereNull('fecha_fin')
                ->first();
            if ($enteBien) {
                $enteBien->update([
                    'fecha_fin' => now()
                ]);
            }
            $bien->entes()->attach($request['entcodigo'], [
                'uejcodigo' => $request['entuejcodigo'],
                'fecha_inicio' => now(),
                'vinculo' => $request['vinculo'],
                'origen' => 'Actual',
                'id_relacion' => $uuid,
                'observaciones' => $request['observaciones']
            ]);
            $dependenciaBien = DependenciaBien::where('id_bien', $request['id_bien'])
                ->where('origen', 'Actual')
                ->whereNull('fecha_fin')
                ->first();
            if ($dependenciaBien) {
                $dependenciaBien->update([
                    'fecha_fin' => now()
                ]);
            }
            $bien->dependencias()->attach($request['depcodigo'], [
                'uejcodigo' => $request['depuejcodigo'],
                'fecha_inicio' => now(),
                'origen' => 'Actual',
                'ubic_fisica' => $request['ubic_fisica'],
                'id_relacion' => $uuid
            ]);
            DB::commit();
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Ocurrió un error al registrar el bien.',
                'code' => $e->getCode(),
                'error' => $e->getMessage()
            ]);
        }
    }

    public function findByBien($id)
    {
        try {
            $bien = Bien::with(['entes'])->find($id);
            $entes = $bien->entes;
            return $this->successResponse('Entes obtenidos correctamente', $entes);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener los entes del bien.', 500);
        }
    }
}
