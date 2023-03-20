<?php

namespace App\Http\Controllers;

use App\Models\tarifa;
use App\Http\Requests\StoretarifaRequest;
use App\Http\Requests\UpdatetarifaRequest;
use App\Models\suscevent;
use App\Models\suscripcion;
use App\Models\vehiculo;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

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
    public function query_showVehi_1(Request $request): Response
    {

        $vh = vehiculo::find('1');
        $datVeh = unserialize($vh->vh_data);

        $susc = suscripcion::where('ss_idVehiculo', $vh->id)->latest('id')->first();
        $evenUsado = suscevent::where('ss_idSusc', $susc->id)->count('id');

        // * Verificar pase disponible
        $calRes = [
            'rest_1' => $susc->ss_cantDia,
            'rest_2' => $evenUsado,
            'rest_3' => 0
        ];
        $estado = false;
        if ($susc->ss_cantDia > $evenUsado) {
            // return response(['estado' => false, 'mensaje' => 'Limite Diario Superado'], 201);
            // * insetar evento
            $newEvento = new suscevent();
            $newEvento->ss_idVehiculo = $vh->id;
            $newEvento->ss_idSusc = $susc->id;
            $newEvento->ss_nro = $evenUsado + 1;
            $newEvento->ca_est = 1;
            $newEvento->ca_idUsu = Auth::user()->id;
            $newEvento->ca_tipo = 'create';
            $est_newEvento = $newEvento->save();
            $estado = true;
            if (!$est_newEvento) {
                return response(['estado' => false, 'tipo' => 'ErrorServer'], 400);
            }
            $calRes = [
                'rest_1' => $susc->ss_cantDia,
                'rest_2' => $evenUsado + 1,
                'rest_3' => $susc->ss_cantDia - ($evenUsado + 1)
            ];
        }
        return response([
            'estado' => $estado,
            'data' => $vh,
            'calRes' => $calRes,
            'dataVh' => $datVeh,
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
