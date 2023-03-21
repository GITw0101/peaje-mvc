<?php

namespace App\Http\Controllers;

use App\Models\facturacion;
use App\Http\Requests\StorefacturacionRequest;
use App\Http\Requests\UpdatefacturacionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class FacturacionController extends Controller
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
    public function emicionFac()
    {

        $response = Http::get('https://jsonplaceholder.typicode.com/todos/1');

        return $response;




        $client = new Client([
            // Base URI is used with relative requests
            'base_uri' => 'https://jsonplaceholder.typicode.com/',
            // You can set any number of default request options.
            'timeout'  => 2.0,
        ]);
        $response = $client->request('GET', 'todos/1');
        $respuesta = json_decode($response->getBody()->getContents());

        return response(['estado' => $respuesta], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorefacturacionRequest $request): RedirectResponse
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(facturacion $facturacion): Response
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(facturacion $facturacion): Response
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatefacturacionRequest $request, facturacion $facturacion): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(facturacion $facturacion): RedirectResponse
    {
        //
    }
}
