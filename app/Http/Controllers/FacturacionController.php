<?php

namespace App\Http\Controllers;

use App\Models\facturacion;
use App\Http\Requests\StorefacturacionRequest;
use App\Http\Requests\UpdatefacturacionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use stdClass;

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
    public function emicionFac():Response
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
        $urlClick = "https://clic.naabol.com.bo:8443/clic-core/facturas/recibir-sincrono";
        $datosGenerales = [
            "nitEmisor" => "419945029",
            "sucursalEmisor" => 0,
            "puntoVentaEmisor" => 1,
            "codigoIntegracion" => "1025000001832577",
            "codigoCliente" => "N/A",
            "celularCliente" => null,
            "emailCliente" => "vlopez@mc4.com.boo",
            "atributosAdicionalesGeneral" => []
        ];
        $cabecera = [
            "tipoDocumentoFiscal" => 1,
            "tipoDocumentoSector" => "23",
            "codigoExcepcion" => null,
            "tipoEmision" => 1,
            "fechaEmision" => null,
            "nombreRazonSocial" => "S/N",
            "tipoDocumentoIdentidad" => "NIT",
            "numeroDocumento" => "0",
            "complemento" => null,
            "fechaEmisionFactura" => null,
            "metodoPago" => "1",
            "codigoMoneda" => "BOB",
            "tipoCambio" => 6.96,
            "montoTotalMoneda" => 143.68,
            "montoTotal" => 1000,
            "montoTotalSujetoIva" => 1000,
            "usuario" => "admin"
        ];
        $detalle = [
            "codigoProducto" => "99101",
            "descripcion" => "PIZARRA BITUMINOSA O DE ACEITE Y ARENAS DE ALQUITRÁN",
            "cantidad" => 1,
            "precioUnitario" => 1000,
            "subtotal" => 1000,
            "montoDescuentoDetalle" => null,
            "codigoDetalleTransaccion" => 1,
            "codigoUnidadMedida" => "58"
        ];
        $det = array();
        array_push($det, $detalle);
        $data = [
            "datosGenerales" => $datosGenerales,
            "documentoFiscal" => [
                "cabecera" => $cabecera,
                "detalle" => $det
            ]
        ];
        $response = Http::withToken(
            "eyJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ3ZWJTZXJ2aWNlcyIsImlhdCI6MTY2Mjk4NzA4MSwiZXhwIjoyMjk0MTM5MDgxfQ.YEHBqciwMmQV2IKi5BbIEFo3xcHt2lbLswMII5GuxNo"
        )->withOptions(["verify" => false])->post($urlClick, $data);
        
        // return response(['estatus' => $response->status(), 'body' => json_decode($response->body())], 201);

        if ($response->status() >= 200 || $response->status() <= 299) {
            $facEmitida = json_decode($response->body());
            dd(gettype($facEmitida));
            $fac = new facturacion();
            $fac->fc_codigo = $facEmitida->codigo;
            $fac->fc_respuesta = $facEmitida->respuesta;
            $fac->fc_mensaje = $facEmitida->mensaje;
            $fac->fc_urlDoc = $facEmitida->urlDocumento;
            $fac->fc_idDoc = $facEmitida->idDocumento;
            $fac->fc_leyenda = $facEmitida->leyenda;
            $fac->fc_tipoEmision = $facEmitida->tipoEmision;
            $fac->fc_tipoEmiDesc = $facEmitida->tipoEmisionDescripcion;
            $fac->fc_cuf = $facEmitida->cuf;
            $fac->fc_cufd = $facEmitida->cufd;
            $fac->fc_cuis = $facEmitida->cuis;
            $fac->fc_numFac = $facEmitida->numeroFactura;
            $fac->fc_fechaEmi = $facEmitida->fechaEmision;
            $fac->fc_estDocFis = $facEmitida->estadoDocumentoFiscal;
            $fac->fc_docRecepSin = $facEmitida->codigoRecepcionSin;
            $fac->fc_codIntegracion = $facEmitida->codigoIntegracion;
            $fac->urlSin = $facEmitida->urlSin;
            $fac->fc_idCliente = null;
            $fac->fc_idTurnos = null;
            $fac->fc_data = serialize($response->body());
            $fac->ca_est = 1;
            $fac->ca_idUsu = Auth::user()->id;
            $fac->ca_tipo = 'create';
            $res = $fac->save();

            $response = ["status" => $response->status(), "idFactura" => $fac->id];
            return response($response, 201);
        }
        return response(['estatus' => $response->status(), 'body' => json_decode($response->body())], 400);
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
