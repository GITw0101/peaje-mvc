<?php

use App\Http\Controllers\conciController;
use App\Models\turno;
use App\Models\facturacion;
use App\Models\bitacReinPrin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TurnoController;
use App\Http\Controllers\TarifaController;
use App\Http\Controllers\reporteController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\FacturacionController;
use App\Http\Controllers\SuscripcionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'login')->middleware('guest')->name('login');
Route::post('login', [LoginController::class, 'Login'])->middleware('guest');
Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::view('home', 'home')->middleware('auth');
Route::view('pagHome', 'pagHome')->middleware('auth');
Route::prefix('peaje')->middleware('auth')->group(function () {
    Route::get('', [TarifaController::class, 'viewHome']);
    Route::get('query_showVehi_1', [TarifaController::class, 'query_showVehi_1']);
});

Route::prefix('factura')->middleware('auth')->group(function () {
    Route::get('emitir/{tipo}', [FacturacionController::class, 'emicionFac']);
    Route::get('showPdf/{pdf}', [FacturacionController::class, 'showPdf']);
});

Route::prefix('suscripcion')->middleware('auth')->group(function () {
    Route::get('/', [SuscripcionController::class, 'index']);
    Route::post('create', [SuscripcionController::class, 'create']);
    Route::get('query_list_1', [SuscripcionController::class, 'query_list_1']);
});

Route::prefix('vehiculo')->middleware('auth')->group(
    function () {
        Route::get('/', [VehiculoController::class, 'index']);
        Route::get('query_list_1', [VehiculoController::class, 'query_list_1']);
        Route::get('query_searchVehiculo_1', [VehiculoController::class, 'query_searchVehiculo_1']);
        Route::post('query_update', [VehiculoController::class, 'query_update']);
    }
);
Route::prefix('turno')->middleware('auth')->group(
    function () {
        Route::get('/', [TurnoController::class, 'index']);
        Route::get('inicioTurno', [TurnoController::class, 'inicioTurno']);
        Route::get('cierreTurno', [TurnoController::class, 'cierreTurno']);
        Route::get('listaTurnos', [TurnoController::class, 'listaTurnos']);
        Route::get('repor_1/{id}', [TurnoController::class, 'repor_1']);
    }
);
Route::prefix('reporte')->middleware('auth')->group(function () {
    Route::get('/', [reporteController::class, 'index']);
});

Route::prefix('conciliacion')->group(function () {
    Route::get('/', [conciController::class, 'index']);
    Route::get('filtro_1', [conciController::class, 'filtro_1']);
});





// todo =============>  RUTAS GENERALES  CONTROLADOR<===================

Route::controller(facturacion::class)->group(function () {
    Route::get('query_factura/{id}', 'queryDetalle_1');
    Route::get('query_anularFacuta', 'query_anularFacuta');
    Route::get('query_show_fac_anuladas', 'query_show_fac_anuladas');
    Route::get('query_fatData','query_fatData');
});
Route::controller(turno::class)->group(function () {
    Route::get('query_turnoUser_1/{id}', 'query_turnoUser_1');
    Route::get('query_searchFac/', 'query_searchFac');
});
Route::controller(reporteController::class)->group(function () {
    Route::get('query_report_t1', 'query_report_t1');
    Route::get('query_report_p1', 'query_report_p1');
});
// todo =============>  RUTAS GENERALES  CONTROLADOR<===================
