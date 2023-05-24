<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('login', [UserController::class, 'login']);
Route::get('detalleUser', [UserController::class, 'detalleUser'])->middleware('auth:api');
Route::get('logout', [UserController::class, 'logout'])->middleware('auth:api');
Route::get('text', [UserController::class, 'index'])->middleware('auth:api');
// Route::controller(UserController::class)->group(function () {
//     Route::get('detalleUser', 'detalleUser');
//     Route::get('logout', 'logout');
//     Route::get('text', 'index');
// })->middleware('auth');


// Route::get('factura/conciliacion', function () {
//     return $facPeaje = DB::connection('pgsql')->table('facturacions')->where('fc_numFac', 202320)->get();


//        return $facClic = DB::connection('sqlsrv_clic')
//             ->table('sfe_documento_fiscal')
//             // ->where('tipo_factura', 'FACTURA_PREVALORADA')
//             ->count();
//         // return 'hola mundo/';


//     return $facClic = DB::connection('sqlsrv_clic')
//         ->table('sfe_detalle_documento_fiscal')
//         // ->join('sfe_documento_fiscal as df','df.id','sfe_detalle_documento_fiscal.id_sfe_documento_fiscal')
//         ->join('pgsql_l.facturacions', 'sfe_detalle_documento_fiscal.numero_factura', '=', 'pgsql_l.peaje_copia_lp.facturacions.fc_numFac')
//         ->first();
//     return $facClic = DB::join('sqlsrv_clic.sfe_detalle_documento_fiscal', 'pgsql_l.facturacions.fc_numFac', '=', 'sqlsrv_clic.sfe_detalle_documento_fiscal.numero_factura')
//         ->select('facturacions.id')
//         ->first();









//     // return $facClic - $facPeaje;
// });
