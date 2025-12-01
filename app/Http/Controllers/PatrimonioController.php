<?php

namespace App\Http\Controllers;

use App\Imports\PatrimonioImport;
use App\Models\Patrimonio;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class PatrimonioController extends Controller
{

    use ApiResponse;

    public function index()
    {
        return view('admin.patrimonio.import');
    }

    public function find($id)
    {
        try {
            $data = Patrimonio::find($id);
            if ($data) {
                return $this->successResponse('Bien encontrado exitosamente', $data);
            } else {
                return $this->errorResponse('El bien no existe en patrimonio', 200);
            }
        } catch (\Exception $e) {
            return $this->errorResponse('Ocurrió un error en el servidor', 500, $e->getMessage());
        }
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);
        DB::beginTransaction();
        try {
            DB::statement('truncate table ust_temp_bp2025');
            $import = new PatrimonioImport();
            Excel::import($import, $request->file('file'));
            DB::commit();
            $total = DB::table('ust_temp_bp2025')->count();
            return response()->json([
                'success' => true,
                'stats' => 'Se realizaron ' . $total . ' registros en total.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en importación: ' . $e->getMessage());
            return response()->json([
                'error' => 'Importación completada exitosamente'
            ]);
        }
    }
}
