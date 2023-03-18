<?php

namespace App\Http\Controllers;

use App\Models\tarifa;
use App\Http\Requests\StoretarifaRequest;
use App\Http\Requests\UpdatetarifaRequest;
use App\Models\vehiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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
        $vh = vehiculo::find('2');
        return response(['data' => $vh], 200);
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
