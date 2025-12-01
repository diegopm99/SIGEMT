<?php

namespace App\Http\Controllers;

use App\Models\Componente;
use App\Models\Mantenimiento;
use App\Models\Tipo;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.dashboard');
    }

    public function mantenimientosPorMes()
    {
        $currentYear = now()->year;
        $data = Mantenimiento::select(
            DB::raw("TO_CHAR(fecha_ingreso, 'Month', 'NLS_DATE_LANGUAGE=SPANISH') as mes"),
            DB::raw("TO_CHAR(fecha_ingreso, 'MM') as num_mes"),
            DB::raw("COUNT(*) as total")
        )
            ->whereYear('fecha_ingreso', $currentYear)
            ->groupBy(DB::raw("TO_CHAR(fecha_ingreso, 'Month', 'NLS_DATE_LANGUAGE=SPANISH')"), DB::raw("TO_CHAR(fecha_ingreso, 'MM')"))
            ->orderBy(DB::raw("TO_CHAR(fecha_ingreso, 'MM')"))
            ->get();
        return response()->json([
            'labels' => $data->pluck('mes'),
            'values' => $data->pluck('total')->map(fn($v) => (int) $v),
        ]);
    }

    public function tiposMantenimiento()
    {
        $data = Mantenimiento::select(
            'tipo_mantenimiento',
            DB::raw("COUNT(*) as total")
        )
            ->groupBy('tipo_mantenimiento')
            ->get();
        return response()->json([
            'labels' => $data->pluck('tipo_mantenimiento'),
            'values' => $data->pluck('total')->map(fn($v) => (int) $v),
        ]);
    }

    public function tiposBienMasAtendidos()
    {
        $data = Tipo::select('id_tipo', 'nom_tipo')
            ->withCount(['bienes as total_mantenimientos' => function ($query) {
                $query->join('ust_mantenimientos', 'ust_mantenimientos.id_bien', '=', 'ust_bienes.id_bien');
            }])
            ->orderByDesc('total_mantenimientos')
            ->take(5)
            ->get();
        return response()->json([
            'labels' => $data->pluck('nom_tipo'),
            'values' => $data->pluck('total_mantenimientos'),
        ]);
    }

    public function totalComponentesOperativos()
    {
        $total = Componente::where('estado', 'Operativo')->count();

        return response()->json([
            'total' => $total
        ]);
    }
}
