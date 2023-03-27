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
use App\Models\mainsuscripcion;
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
        return $request;
        return response(['estado' => $request->input('data'),], 201);

        $newSus = new mainsuscripcion();
        $newSus->ms_idEmpresa = $request->input('ms_idEmpresa');
        $newSus->ms_Respaldo = $request->input('ms_Respaldo');
        $newSus->ms_paseDia = $request->input('ms_paseDia');
        $newSus->ms_fechaInicio = $request->input('ms_fechaInicio');
        $newSus->ms_fechaFinal = $request->input('ms_fechaFinal');
        $newSus->ms_costo = serialize(['costoTotal' => $request->input('ms_costo_total'), 'costoUnitario' => $request->input('ms_costo_indiviaul')]);
        $newSus->ms_dataVehiculos = serialize([]);
        $newSus->ms_estadoVigencia = true;
        $res = $newSus->save();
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
