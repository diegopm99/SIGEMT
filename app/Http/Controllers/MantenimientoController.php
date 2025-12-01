<?php

namespace App\Http\Controllers;

use App\Models\BienComponente;
use App\Models\Componente;
use App\Models\Mantenimiento;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MantenimientoController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Mantenimiento::withTrashed()
                ->with(['bien', 'tecnico'])->get();
            return response()->json(['data' => $data]);
        }
        return view('admin.mantenimientos.index');
    }

    public function findByBien($id)
    {
        $mantenimientos = Mantenimiento::with(['bien', 'tecnico'])
            ->where('id_bien', $id)
            ->get();
        return $this->successResponse('Mantenimientos obtenidos correctamente', $mantenimientos);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $mantenimiento = Mantenimiento::create([
                'id_bien' => $request['bien'],
                'realizado_por' => $request['usuario-mant'],
                'fecha_ingreso' => $request['ingreso-mant'],
                'fecha_salida' => $request['salida-mant'],
                'tipo_mantenimiento' => $request['tipo-mant'],
                'descripcion' => $request['descrip-mant'],
                'observaciones' => $request['obser-mant']
            ]);
            if ($request->hasFile('doc-mant')) {
                $file = $request->file('doc-mant');
                $path = $file->store("mantenimientos/{$mantenimiento->id_mantenimiento}", 'local');
                $filename = basename($path);
                $mantenimiento->doc_route = $filename;
                $mantenimiento->doc_name = $file->getClientOriginalName();
                $mantenimiento->doc_type = $file->getClientOriginalExtension();
                $mantenimiento->save();
            }
            $existentes = json_decode($request->input('existentes', []), true);
            if (count($existentes) > 0) {
                foreach ($existentes as $data) {
                    $mantenimiento->detalles()->create([
                        'id_comp_instalado' => $data['instalado'],
                        'id_comp_extraido' => $data['extraido'] ?? null,
                        'observaciones' => $data['observaciones'] ?? 'No se encontraron observaciones.'
                    ]);
                    $componente = Componente::where('id_componente', $data['instalado'])->first();
                    $componente->update(['estado' => 'Instalado']);
                    $componente->bienes()->attach($request['bien'], [
                        'fecha_inicio' => now()
                    ]);
                    if (!empty($data['extraido'])) {
                        Componente::where('id_componente', $data['extraido'])
                            ->update([
                                'estado' => $data['estado']
                            ]);
                        BienComponente::where('id_componente', $data['extraido'])
                            ->whereNull('fecha_fin')
                            ->update([
                                'fecha_fin' => now()
                            ]);
                    }
                }
            }
            $nuevos = json_decode($request->input('nuevos', []), true);
            if (count($nuevos) > 0) {
                foreach ($nuevos as $data) {
                    $componente = Componente::create([
                        'id_tipo' => $data['id_tipo'],
                        'id_marca' => $data['id_marca'],
                        'capacidad' => $data['capacidad'],
                        'modelo' => $data['modelo'],
                        'num_serie' => $data['num_serie'],
                        'estado' => 'Instalado',
                        'otros' => $data['otros'] ?? 'Sin otras características'
                    ]);
                    $mantenimiento->detalles()->create([
                        'id_comp_instalado' => $componente->id_componente,
                        'id_comp_extraido' => $data['extraido'] ?? null,
                        'observaciones' => $data['observaciones'] ?? 'No se encontraron observaciones.'
                    ]);
                    $componente->bienes()->attach($request['bien'], [
                        'fecha_inicio' => now()
                    ]);
                    if (!empty($data['extraido'])) {
                        Componente::where('id_componente', $data['extraido'])
                            ->update([
                                'estado' => $data['estado']
                            ]);
                        BienComponente::where('id_componente', $data['extraido'])
                            ->whereNull('fecha_fin')
                            ->update([
                                'fecha_fin' => now()
                            ]);
                    }
                }
            }
            DB::commit();
            return $this->successResponse('Mantenimiento registrado correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Error al registrar el mantenimiento: ' . $e->getMessage(), 500);
        }
    }



    public function verArchivo($id_mantenimiento, $archivo)
    {
        // Verificar permisos primero
        if (!auth()->check()) {
            abort(403, 'No autorizado');
        }

        // También puedes validar roles aquí:
        // if (!auth()->user()->hasRole('tecnico')) abort(403);

        $path = "mantenimientos/{$id_mantenimiento}/{$archivo}";

        if (!Storage::disk('local')->exists($path)) {
            abort(404, 'Archivo no encontrado');
        }

        $fullPath = storage_path('app/' . $path);
        $mime = mime_content_type($fullPath);
        $content = Storage::disk('local')->get($path);

        return response($content, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $archivo . '"'
        ]);
    }
}
