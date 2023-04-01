<?php

namespace App\Http\Controllers;

use App\Models\turno;
use App\Http\Requests\StoreturnoRequest;
use App\Http\Requests\UpdateturnoRequest;
use App\Models\facturacion;
use Illuminate\Support\Facades\Auth;

class TurnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $idUltimaFactura = turno::where('t_idUsuario', Auth::user()->id)->latest('id')->value('t_idFinal') ?? 0;
        $facVehiculo = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_tipo', 'v')->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->count('id');
        $facMoto = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_tipo', 'm')->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->count('id');
        $datos = [
            'Tv' =>  intval($facVehiculo),
            'Bv' => intval($facVehiculo) * 6,
            'Tm' => intval($facMoto),
            'Bm' => intval($facMoto) * 4,
        ];
        return view('turno.turnoHome')->with('datos', $datos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function cierreTurno()
    {
        $idUltimaFactura = facturacion::where('ca_idUsu', Auth::user()->id)->latest('id')->value('id');

        $facVehiculo = facturacion::where('fc_tipo', 'v')->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->count('id');
        $facMoto = facturacion::where('fc_tipo', 'm')->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->count('id');


        $make = new turno();
        $make->t_idUsuario = Auth::user()->id;
        $make->t_idFacturaIncio = '';
        $make->t_idFinal = $idUltimaFactura;
        $make->t_Total = (intval($facVehiculo) * 6) + (intval($facMoto) * 4);
        $make->ca_est = 1;
        $make->ca_idUsu = Auth::user()->id;
        $make->ca_tipo = 'create';
        $make->save();



        return response(['estado' => true,'data'=>$idUltimaFactura], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreturnoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(turno $turno)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(turno $turno)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateturnoRequest $request, turno $turno)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(turno $turno)
    {
        //
    }
}
