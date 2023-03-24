<?php

namespace App\Http\Controllers;

use App\Models\empresa;
use App\Http\Requests\StoreempresaRequest;
use App\Http\Requests\UpdateempresaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        //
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
    public function store(StoreempresaRequest $request): RedirectResponse
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(empresa $empresa): Response
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(empresa $empresa): Response
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateempresaRequest $request, empresa $empresa): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(empresa $empresa): RedirectResponse
    {
        //
    }
}
