<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BienController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ComponenteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DependenciaController;
use App\Http\Controllers\HistorialSoftwareController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\PatrimonioController;
use App\Http\Controllers\EnteController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\SoftwareController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('login');
})->middleware('redirect.role');

Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('redirect.role');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/mantenimientos/{id}/{archivo}', [MantenimientoController::class, 'verArchivo']);
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:Administrador'])
    ->group(function () {
        Route::redirect('/', '/admin/dashboard');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        
        Route::get('/bienes', [BienController::class, 'index'])->name('bienes.index');
        Route::get('/patrimonio/{codigo_pat}', [PatrimonioController::class, 'find'])->whereNumber('codigo_pat');

        Route::get('/componentes', [componenteController::class, 'index'])->name('componentes.index');
        Route::get('/mantenimientos', [MantenimientoController::class, 'index'])->name('mantenimientos.index');

        Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
        Route::post('/categorias/store', [CategoriaController::class, 'store']);
        Route::post('/categorias/update', [CategoriaController::class, 'update']);
        Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->whereNumber('id');
        Route::put('/categorias/restore/{id}', [CategoriaController::class, 'restore'])->whereNumber('id');

        Route::get('/tipos', [TipoController::class, 'index'])->name('tipos.index');
        Route::post('/tipos/store', [TipoController::class, 'store']);
        Route::post('/tipos/update', [TipoController::class, 'update']);
        Route::delete('/tipos/{id}', [TipoController::class, 'destroy'])->whereNumber('id');
        Route::put('/tipos/restore/{id}', [TipoController::class, 'restore'])->whereNumber('id');
        Route::get('/tipos/software', [TipoController::class, 'tiposSoftware']);
        Route::get('/tipos/filtrados', [TipoController::class, 'getTiposFiltrados']);

        Route::get('/marcas', [MarcaController::class, 'indexWithTrashed'])->name('marcas.index');
        Route::get('/marcas/index', [MarcaController::class, 'index']);
        Route::post('/marcas/store', [MarcaController::class, 'store']);
        Route::post('/marcas/update', [MarcaController::class, 'update']);
        Route::delete('/marcas/{id}', [MarcaController::class, 'destroy'])->whereNumber('id');
        Route::put('/marcas/restore/{id}', [MarcaController::class, 'restore'])->whereNumber('id');

        Route::get('/software', [SoftwareController::class, 'indexWithTrashed'])->name('software.index');
        Route::post('/software/store', [SoftwareController::class, 'store']);
        Route::post('/software/update', [SoftwareController::class, 'update']);
        Route::delete('/software/{id}', [SoftwareController::class, 'destroy'])->whereNumber('id');
        Route::put('/software/restore/{id}', [SoftwareController::class, 'restore'])->whereNumber('id');

        Route::get('/patrimonio', [PatrimonioController::class, 'index'])->name('patrimonio.index');
        Route::post('/patrimonio/import', [PatrimonioController::class, 'importExcel']);

        Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios/store', [UserController::class, 'store']);
        Route::post('/usuarios/update', [UserController::class, 'update']);
        Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->whereNumber('id');
        Route::put('/usuarios/restore/{id}', [UserController::class, 'restore'])->whereNumber('id');
        Route::get('/roles', [RolController::class, 'index']);


        Route::get('/dashboard/componentes-operativos', [DashboardController::class, 'totalComponentesOperativos']);
        Route::get('/dashboard/mantenimientos-por-mes', [DashboardController::class, 'mantenimientosPorMes']);
        Route::get('/dashboard/tipos-mantenimiento', [DashboardController::class, 'tiposMantenimiento']);
        Route::get('/dashboard/tipos-bienes-atendidos', [DashboardController::class, 'tiposBienMasAtendidos']);
    });

Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'role:Usuario'])
    ->group(function () {
        Route::get('/app', function () {
            return view('tecnico.index');
        })->name('app');

        Route::get('/bienes/find/{cod_pat}', [BienController::class, 'find']);
        Route::post('/bienes/store', [BienController::class, 'store']);

        Route::get('/categorias/getCategoriasSinComponentes', [CategoriaController::class, 'getCategoriasSinComponentes']);

        Route::get('/tipos/{id}', [TipoController::class, 'find'])->whereNumber('id');
        Route::get('/tipos/getTiposComponentes', [TipoController::class, 'getTiposComponentes']);

        Route::get('/marcas', [MarcaController::class, 'index']);

        Route::get('/software', [SoftwareController::class, 'index']);
        Route::get('/software/{id}', [SoftwareController::class, 'findByBien'])->whereNumber('id');
        Route::post('/software/store', [HistorialSoftwareController::class, 'store']);

        Route::get('/mantenimientos/{id}', [MantenimientoController::class, 'findByBien'])->whereNumber('id');
        Route::post('/mantenimiento/store', [MantenimientoController::class, 'store']);

        Route::get('/componentes/{id}', [ComponenteController::class, 'findByBien'])->whereNumber('id');
        Route::get('/componentes/getInstalled/{id}', [ComponenteController::class, 'getInstalledByBien'])->whereNumber('id');
        Route::get('/componentes/listar-extraidos', [ComponenteController::class, 'listarExtraidos']);
        Route::post('/componentes/store-multiple', [ComponenteController::class, 'storeMultiple']);
        Route::put('/componentes/update', [ComponenteController::class, 'update']);

        Route::get('/entes', [EnteController::class, 'index']);
        Route::get('/entes/{id}', [EnteController::class, 'findByBien'])->whereNumber('id');
        Route::get('/ente/tecnicos', [EnteController::class, 'indexTecnicos']);

        Route::get('/dependencias', [DependenciaController::class, 'index']);

        Route::get('/patrimonio/find/{id}', [PatrimonioController::class, 'find']);
    });

Route::view('/test', 'test');
