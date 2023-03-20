<?php

namespace App\Http\Controllers;

use App\Models\suscevent;
use App\Http\Requests\StoresusceventRequest;
use App\Http\Requests\UpdatesusceventRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class SusceventController extends Controller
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
    public function store(StoresusceventRequest $request): RedirectResponse
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(suscevent $suscevent): Response
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(suscevent $suscevent): Response
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatesusceventRequest $request, suscevent $suscevent): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(suscevent $suscevent): RedirectResponse
    {
        //
    }
}
