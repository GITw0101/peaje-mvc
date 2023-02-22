<?php

namespace App\Http\Controllers;

use App\Models\vehiculo;
use App\Http\Requests\StorevehiculoRequest;
use App\Http\Requests\UpdatevehiculoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return response()->view('')->header('Content-Typo', 'json');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        //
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
    public function show(vehiculo $vehiculo): Response
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(vehiculo $vehiculo): Response
    {
        //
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
