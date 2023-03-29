<?php

use App\Http\Controllers\FacturacionController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SuscripcionController;
use App\Http\Controllers\TarifaController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;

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

Route::view('/', 'login')->name('login')->middleware('guest');
Route::post('login', [LoginController::class, 'Login'])->middleware('guest');
Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::view('home', 'home')->middleware('auth');
Route::view('pagHome', 'pagHome')->middleware('auth');
Route::prefix('peaje')->group(function () {
    Route::get('', [TarifaController::class, 'viewHome']);
    Route::get('query_showVehi_1', [TarifaController::class, 'query_showVehi_1']);
});

Route::prefix('factura')->middleware('auth')->group(function () {
    Route::get('emitir', [FacturacionController::class, 'emicionFac']);
    Route::get('showPdf', [FacturacionController::class, 'showPdf']);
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




Route::prefix('EstPosPag')->group(function () {
});
Route::prefix('Reportes')->group(function () {
});
Route::prefix('Parametros')->group(function () {
});
