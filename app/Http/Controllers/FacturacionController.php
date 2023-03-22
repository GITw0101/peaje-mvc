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
    public function emicionFac(): Response
    {
        // $token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiMjliOTllZjc1ODNmYWVhNjVkMTJiODZmNTliZjdlYzU1ZGM5MTZmMzM3YTE3NDllMDY4NzViYWNkY2I0OTI4MjMxOGNmZGEyZTcyNzRiY2MiLCJpYXQiOjE2Nzk0NTUxMzAuNzcwMzY2LCJuYmYiOjE2Nzk0NTUxMzAuNzcwMzY4LCJleHAiOjE3MTEwNzc1MzAuNzYzODkzLCJzdWIiOiIxIiwic2NvcGVzIjpbXX0.cqFsT1A9UWzefRv4v1xP_aSMF_Gk9T-DevDIBI0jfhU7cw1Nx7yEzXIUJniNtzq9XXs1zOUaBDnwh3ylcQ0WqD_t4QyR35aphY-ywQx-RF2exbK9GGsrw_bMrbg2fWgpWAVEvg4TskNbn7vlQFUENvuyiThNN04Wtbzf20BQEGntgnuk__CtG0Q38r-mrES4kJUgkRtPk5HkCP480YtaDCILSUfzpSxdecABGqF2kUPWg7truVfCliPcmL-D3_jwTgIP1VdK9EK7hsKdZdThxtvIpLpn_6uAtVgUIxkMXNTWRK6_2_Z1olPUvuYeg5inb9IIAVWaOXty86TJLffGwpBA4nLIwSmUa3VFb_N1gkjCrrx1X2E6EIVOq2ZL2abZBqLMBHWkJ3WATAkGFYYkis43DDyOx5xILF_lpZ09uYUJCW4xedJP4pb8dE2iJNR5R3PDy_vvakUdKhGsjraS_lpr1uyruEX5pLuXIsX2QS6cjCnC_eIkei71fbLRGJYASe2FFJTDFFt-VTuOfUJCrHMTvGPqY3q3XTb5v8vVu5oO0tGMHVSqfw48AIVy8WLP2x-O7HbiDBmZ2Wvcuwm9vuANdKOg-lBzA6ViGiMGizVljsXq3tLSKlWUyKmuHzt1mXPrSpCrgT595vGoQes1T2xWEBEVFJfnLY8ub_heaPw';
        // $client = new Client(['base_uri' => 'http://127.0.0.1:8080/api/']);
        // $response = $client->post('login', [
        //     'headers' => [
        //         'Authorization' => 'Bearer ' . $token,
        //         'Accept' => 'application/json',
        //     ],
        //     'form_params' => [
        //         'email' => '111@111.com',
        //         'password' => '12345',
        //     ],
        // ]);
        // return json_decode($response->getStatusCode());


        $response = Http::withToken(
            "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiZDE3OTcxMjc5OWQ2ZDg2NWJjYjI1MDU3ODI5YjBmMjMwZDQxM2RhODM2MDVmYmQxNmUwYTFmYzE3ZDUxNDllMDg3Yjk2MmZjNDI0MzgwOTAiLCJpYXQiOjE2Nzk0NTU5MDAuMjI1MTU5LCJuYmYiOjE2Nzk0NTU5MDAuMjI1MTYsImV4cCI6MTcxMTA3ODMwMC4yMjE2MDYsInN1YiI6IjEiLCJzY29wZXMiOltdfQ.hZn9AL-ozF889sI4xq0JSc5fPVy3JFyVUMw2W7JcgCUdzQ_zBPtfWR2PbJsBgqR0yY2ul8Bal3gP5CzM9c4yZi4rqZKsMLlbHclW4AGojnTNFfmJcIGIKk5e66yH7wEX_LIyyyMBRPFSW_VVYLQoZ1bbZF2jRRJiLI-tE95twnuteb24GxQt7WJokP-kihviGL2_K4TRQO6MN8-WV4voMtpwWJyk4fEDtKGI7Usyx3qh-0CFAzeov5MDOYfBqtUxZbrfE1D0b4kI7rmamZ0zoXD-tdP23eOIXb8pmR6w2DXsCltUmuPlc2KuFDwVUJf6V6Yh1U-1KMZcVuLdMkHpeyvQQuMOwSICVzr9Py4qPBL8EnQONEEAAPMaGTeMzGRqT3kACiUfIIYQ2BihgvMCNytL6Edp8FnGqCwKMXQ9WMiAkFSyrat_YkHlWjR9VV61t5MUm3Q0pIFLNhe4GoHqGQwAtsprhfVpVq7e8ohFmMy557zvgJSXOX_tdCP3PMDq3rUkmQq1qGM_qyY-3uKg_JQLexgYRnCYrfWfy121y4mXnOVWxK9PrzAMJqmfGA2tWOZ9zgli4eq1nCKfJ52OJTxiIHATVUDZfLbgCdb21BVVemhvv_rePJApMFa2Z4lA2JdqO9XiypiRUw0cWR58mDEDrLDvG2NLjTAFFRgtoTE"
        )->post('http://127.0.0.1:8080/api/login', [
            'email' => '111@111.com',
            'password' => '12345',
        ]);

        return response(['estatus' => $response->status(), 'body' => json_decode($response->body())], 201);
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
