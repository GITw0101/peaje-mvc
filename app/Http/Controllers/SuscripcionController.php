<?php

namespace App\Http\Controllers;

use stdClass;
use App\Models\empresa;
use App\Models\suscripcion;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoresuscripcionRequest;
use App\Http\Requests\UpdatesuscripcionRequest;
use App\Models\codvehi;
use App\Models\mainsuscripcion;
use Illuminate\Support\Facades\Auth;
use Psy\CodeCleaner\ReturnTypePass;

class SuscripcionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $data = ["empresas" => empresa::orderBy('em_codigo', 'asc')->get(), "suscripcion" => suscripcion::get()];
        return response()->view('suscripcion.home', $data);
    }
    public function create(Request $request)
    {

        $newSus = new suscripcion();
        $newSus->ss_Respaldo = $request->input('ms_Respaldo');
        $newSus->ss_paseDia = $request->input('ms_paseDia');
        $newSus->ss_fechaInicio = $request->input('ms_fechaInicio');
        $newSus->ss_fechaFinal = $request->input('ms_fechaFinal');
        $newSus->ss_costo = serialize(['costoU' => $request->input('ms_costo_indiviaul'), 'costoT' => $request->input('ms_costo_total')]);
        $newSus->ss_estadoVigencia = 1;
        $newSus->ss_dataVehiculos = serialize($request->input('dataVehiculos'));
        $newSus->ss_idEmpresa = null;
        $newSus->ca_est = 1;
        $newSus->ca_idUsu = Auth::user()->id;
        $newSus->ca_tipo = 'create';
        $res = $newSus->save();

        $listaV = [];
        // $listaV = gettype($request->input('dataVehiculos'));
        if ($res) {
            foreach ($request->input('dataVehiculos') as $key => $value) {
                array_push($listaV, $value['id']);
            }
        }
        $actualizandoCodVehiculo = codvehi::whereIn('cv_idVehiculo', $listaV)->update([
            'cv_idSuscripcion' => $newSus->id,
        ]);


        return response([
            'resul' => true,
        ], 201);








        if (!$res) {
            return response(['estado' => true,], 500);
        }
        return response(['estado' => true,], 201);
    }
    public function store(StoresuscripcionRequest $request): RedirectResponse
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(suscripcion $suscripcion): Response
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(suscripcion $suscripcion): Response
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatesuscripcionRequest $request, suscripcion $suscripcion): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(suscripcion $suscripcion): RedirectResponse
    {
        //
    }
}
