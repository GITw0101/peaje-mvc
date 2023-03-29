<?php

namespace App\Http\Controllers;

use App\Models\tarifa;
use App\Http\Requests\StoretarifaRequest;
use App\Http\Requests\UpdatetarifaRequest;
use App\Models\codvehi;
use App\Models\suscevent;
use App\Models\suscripcion;
use App\Models\vehiculo;
use Carbon\Carbon;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use stdClass;

class TarifaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function viewHome(): Response
    {
        return response()->view('tarifa.home');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function query_showVehi_1(Request $request)
    {

        $estado = false;
        $datos = new stdClass();
        $Codigo = codvehi::where('cv_codigo', $request->input('lectura'))->first();
        if ($Codigo == null) {
            return response([
                'estado' => 'warning_0',
                'datos' => $datos,
            ], 200);
        }
        $vehiculo = vehiculo::find($Codigo->cv_idVehiculo);
        $datos->vehiculo =  $vehiculo;
        if ($Codigo->cv_idSuscripcion < 1) {
            return response([
                'estado' => 'warning_2',
                'datos' => $datos,
            ], 200);
        }
        $eventos = suscevent::where('se_idSusc', $Codigo->cv_idSuscripcion)->whereDate('created_at', Carbon::now())->count('id');
        $susc = suscripcion::where('id', $Codigo->cv_idSuscripcion)->latest('id')->first();
        // return ['eventos'=>$eventos,'sus'=>$susc->ss_paseDia];
        if ($eventos >= $susc->ss_paseDia) {
            return response([
                'estado' => 'warning_3',
                'datos' => $datos,
            ], 200);
        }
        // * insetar evento
        $newEvento = new suscevent();
        $newEvento->se_idVehiculo = $vehiculo->id;
        $newEvento->se_idSusc = $susc->id;
        

        $newEvento->ca_est = 1;
        $newEvento->ca_idUsu = Auth::user()->id;
        $newEvento->ca_tipo = 'create';
        $est_newEvento = $newEvento->save();
        $estado = true;
        if (!$est_newEvento) {
            return response(['estado' => false, 'tipo' => 'ErrorServer'], 400);
        }
        $estado = true;
        $datos->contadores = [
            'rest_1' => $susc->ss_paseDia,
            'rest_2' => $eventos + 1,
            'rest_3' => $susc->ss_paseDia - ($eventos + 1)
        ];

        return response([
            'estado' => $estado,
            'datos' => $datos,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoretarifaRequest $request): RedirectResponse
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(tarifa $tarifa): Response
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tarifa $tarifa): Response
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatetarifaRequest $request, tarifa $tarifa): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tarifa $tarifa): RedirectResponse
    {
        //
    }
}
