<?php

namespace App\Http\Controllers;
//lser jet pro 400 m401dne 182

use App\Models\vehiculo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\UpdatevehiculoRequest;
use DataTables as datatables;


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
        $vehiculo= vehiculo::get();
        return datatables()->of($vehiculo)->toJson();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatevehiculoRequest $request, vehiculo $vehiculo): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(vehiculo $vehiculo): RedirectResponse
    {
        //
    }
}
