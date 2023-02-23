<?php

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

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('test', [VehiculoController::class, 'store']);

Route::prefix('tarifa')->group(function () {
    Route::get('home', [TarifaController::class, 'inicio']);
});
Route::prefix('EstPosPag')->group(function () {
});
Route::prefix('Reportes')->group(function () {
});
Route::prefix('Parametros')->group(function () {
});
