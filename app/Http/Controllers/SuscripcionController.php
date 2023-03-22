<?php

namespace App\Http\Controllers;

use App\Models\suscripcion;
use App\Http\Requests\StoresuscripcionRequest;
use App\Http\Requests\UpdatesuscripcionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class SuscripcionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $data = suscripcion::get();
        return response()->view('suscripcion.home', $data);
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
