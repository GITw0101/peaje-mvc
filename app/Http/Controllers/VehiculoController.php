<?php

namespace App\Http\Controllers;
//lser jet pro 400 m401dne 182

use App\Models\vehiculo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\UpdatevehiculoRequest;
use App\Models\codvehi;
use DataTables as datatables;
use Illuminate\Support\Facades\Auth;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $list = vehiculo::get();

        return response()->view('vehiculo.home', ['lista' => $list])->header('Content-Typo', 'json');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(): Response
    {
        return response(['name' => 'calos', 'age' => '14'], 200)->header('Contet-type', 'json');
    }

    /**
     * Display the specified resource.
     */
    public function query_searchVehiculo_1(Request $request): Response
    {

        if ($request->input('tipo') == 1) {
            $data = vehiculo::where('vehiculos.vh_Placa', 'iLike', '%' . $request->input('id') . '%')
                ->join('codvehis as c', 'c.cv_idVehiculo', 'vehiculos.id')
                ->get();
        }


        if ($data != null) {
            return response(['mensaje' => true, 'data' => $data], 200);
        }
        return response(['mensaje' => false], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function query_list_1()
    {
        $vehiculo = vehiculo::get();

        foreach ($vehiculo as $key => $value) {
            $vehiculo[$key]['cv_codigo'] = codvehi::where('cv_idVehiculo', $value->id)->value('cv_codigo');
        }
        return datatables()->of($vehiculo)->toJson();
    }

    /**
     * Update the specified resource in storage.
     */
    public function query_update(Request $request)
    {
        $upve = vehiculo::find($request->input('id'));
        $upve->vh_Propietario = $request->input('vh_Propietario');
        $upve->vh_Empresa = $request->input('vh_Empresa');
        $upve->vh_Placa = $request->input('vh_Placa');
        $upve->vh_Color = $request->input('vh_Color');
        $upve->vh_Tipo = $request->input('vh_Tipo');
        $upve->vh_Marca = $request->input('vh_Marca');
        $upve->vh_Modelo = $request->input('vh_Modelo');
        $upve->ca_idUsu = Auth::user()->id;
        $upve->ca_tipo = 'update';
        $res = $upve->save();

        $existencia = codvehi::where('cv_idVehiculo', $upve->id)->first();
        $codBusqueda = codvehi::where('cv_codigo', $request->input('cv_codigo'))->first();

        if ($existencia == null && $codBusqueda == null) {
            $newcod = new codvehi();
            $newcod->cv_idVehiculo = $upve->id;
            $newcod->cv_idSuscripcion = 0;
            $newcod->cv_codigo = $request->input('cv_codigo');
            $newcod->save();
            $data = ($res) ? ['estado' => true, 'mensaje' => 'Datos Actualizados'] : ['estado' => false, 'mensaje' => 'error'];
            return response($data, 201);
        }

        if ($codBusqueda == null) {
            # code...
            $res = codvehi::where('cv_idVehiculo', $upve->id)->update(['cv_codigo' => $request->input('cv_codigo')]);
            $data = ($res) ? ['estado' => true, 'mensaje' => 'Codigo Actualizado'] : ['estado' => false, 'mensaje' => 'error'];
            return response($data, 201);
        }
        $data =  ['estado' => false, 'mensaje' => 'Error!. Codigo duplicado'];
        return response($data, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(vehiculo $vehiculo): RedirectResponse
    {
        //
    }
}
