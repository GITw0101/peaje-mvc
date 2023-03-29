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
            "usuario" => "admin",
            "identificadorFormato" => "preValoradaRollo"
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

    public function showPdf()
    {
        $pdf = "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WzAgMCAyMDcgNjUwXT4+CmVuZG9iago3IDAgb2JqClsxIDAgUi9YWVogMCA2NjAgMF0KZW5kb2JqCjIgMCBvYmoKPDwvU3VidHlwZS9UeXBlMS9UeXBlL0ZvbnQvQmFzZUZvbnQvSGVsdmV0aWNhL0VuY29kaW5nL1dpbkFuc2lFbmNvZGluZz4+CmVuZG9iagozIDAgb2JqCjw8L1N1YnR5cGUvVHlwZTEvVHlwZS9Gb250L0Jhc2VGb250L0hlbHZldGljYS1Cb2xkL0VuY29kaW5nL1dpbkFuc2lFbmNvZGluZz4+CmVuZG9iago2IDAgb2JqCjw8L0tpZHNbMSAwIFJdL1R5cGUvUGFnZXMvQ291bnQgMS9JVFhUKDIuMS43KT4+CmVuZG9iago4IDAgb2JqCjw8L05hbWVzWyhKUl9QQUdFX0FOQ0hPUl8wXzEpIDcgMCBSXT4+CmVuZG9iago5IDAgb2JqCjw8L0Rlc3RzIDggMCBSPj4KZW5kb2JqCjEwIDAgb2JqCjw8L05hbWVzIDkgMCBSL1R5cGUvQ2F0YWxvZy9QYWdlcyA2IDAgUi9WaWV3ZXJQcmVmZXJlbmNlczw8L1ByaW50U2NhbGluZy9BcHBEZWZhdWx0Pj4+PgplbmRvYmoKMTEgMCBvYmoKPDwvTW9kRGF0ZShEOjIwMjMwMzI5MTcxNzExLTA0JzAwJykvQ3JlYXRvcihKYXNwZXJSZXBvcnRzIExpYnJhcnkgdmVyc2lvbiA1LjYuMCkvQ3JlYXRpb25EYXRlKEQ6MjAyMzAzMjkxNzE3MTEtMDQnMDAnKS9Qcm9kdWNlcihpVGV4dCAyLjEuNyBieSAxVDNYVCk+PgplbmRvYmoKeHJlZgowIDEyCjAwMDAwMDAwMDAgNjU1MzUgZiAKMDAwMDAxMzI1NyAwMDAwMCBuIAowMDAwMDEzNTU4IDAwMDAwIG4gCjAwMDAwMTM2NDYgMDAwMDAgbiAKMDAwMDAwMDAxNSAwMDAwMCBuIAowMDAwMDExNjg4IDAwMDAwIG4gCjAwMDAwMTM3MzkgMDAwMDAgbiAKMDAwMDAxMzUyMyAwMDAwMCBuIAowMDAwMDEzODAyIDAwMDAwIG4gCjAwMDAwMTM4NTYgMDAwMDAgbiAKMDAwMDAxMzg4OCAwMDAwMCBuIAowMDAwMDEzOTkyIDAwMDAwIG4gCnRyYWlsZXIKPDwvSW5mbyAxMSAwIFIvSUQgWzwyMGI5ZWEyYmRlNWM0NmVlNGEzZWI4NDYwMDQyYmE4Nz48MjRkOTNmN2MwNjM1YmYxNWMyZTcyZTY2M2JjOTE2NjY+XS9Sb290IDEwIDAgUi9TaXplIDEyPj4Kc3RhcnR4cmVmCjE0MTYwCiUlRU9GCg==";
        $pdfDecodificado = base64_decode($pdf);
        return response($pdfDecodificado)->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="filename.pdf"');
    }
}
