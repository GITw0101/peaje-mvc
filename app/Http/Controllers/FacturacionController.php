<?php

namespace App\Http\Controllers;

use stdClass;
use App\Models\turno;
use GuzzleHttp\Client;
use App\Models\facturacion;
use Illuminate\Support\Str;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StorefacturacionRequest;
use App\Http\Requests\UpdatefacturacionRequest;
use App\Models\bitacReinPrin;
use Carbon\Carbon;
use PhpParser\Node\Stmt\TryCatch;

class FacturacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function emicionFac($tipo)
    {
        $costo_auto = env('ENT_COSTO_AUTO');
        $cost_moto = env('ENT_COSTO_MOTO');
        $sucursal = env('ENT_SUCURSAL');
        $urlClick = env('ENT_URL') . "clic-core/facturas/recibir-sincrono";
        $urlClick_obtenerPdf = env('ENT_URL') . "clic-core/facturas/";

        //    return ['response'=>$urlClick]; 
        $datosGenerales = [
            "nitEmisor" => "419945029",
            "sucursalEmisor" =>  $sucursal,
            "puntoVentaEmisor" => null,
            "codigoIntegracion" => Str::uuid()->toString(),
            "codigoCliente" => "N/A",
            "celularCliente" => null,
            "emailCliente" => null,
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
            "tipoCambio" => 1,
            "montoTotalMoneda" => ($tipo == 'A') ? $costo_auto : $cost_moto,
            "montoTotal" => ($tipo == 'A') ? $costo_auto : $cost_moto,
            "montoTotalSujetoIva" => ($tipo == 'A') ? $costo_auto : $cost_moto,
            "usuario" => Auth::user()->name,
            "identificadorFormato" => "preValoradaRollo"
        ];
        $detalle = [
            "codigoProducto" => ($tipo == 'A') ? 99102 : 99106,
            "descripcion" => ($tipo == 'A') ? "PEAJE AUTOS" : "PEAJE MOTO",
            "cantidad" => 1,
            "precioUnitario" => ($tipo == 'A') ? $costo_auto : $cost_moto,
            "subtotal" => ($tipo == 'A') ? $costo_auto : $cost_moto,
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


        try {
            // todo ------ factura
            $response = Http::withToken(
                env('ENT_TOKEN')
            )->withOptions(["verify" => false])->post($urlClick, $data);
            $data = json_decode($response->body());
            // todo ------ pdf
            # code...
            $responsePDF = Http::withToken(
                env('ENT_TOKEN')
            )->withOptions(["verify" => false])->get($urlClick_obtenerPdf . $data->idDocumento . '/pdf');
            //todo-------------------------------------

            if ($response->status() == 200 && $responsePDF->status() == 200) {
                $facEmitida = json_decode($response->body());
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
                $fac->fc_fechaEmi = Carbon::parse($facEmitida->fechaEmision)->format('Y-m-d h:i:s');
                $fac->fc_estDocFis = $facEmitida->estadoDocumentoFiscal;
                $fac->fc_docRecepSin = $facEmitida->codigoRecepcionSin;
                $fac->fc_codIntegracion = $facEmitida->codigoIntegracion;
                $fac->fc_urlSin = $facEmitida->urlSin;
                $fac->fc_idCliente = null;
                $fac->fc_idTurnos = turno::where('t_estado', true)->where('ca_idUsu', Auth::user()->id)->max('id');
                $fac->fc_data = serialize($response->body());
                $fac->ca_est = 1;
                $fac->ca_idUsu = Auth::user()->id;
                $fac->ca_tipo = 'create';
                $fac->fc_tipo = ($tipo == 'A') ? 'v' : 'm';
                $res = $fac->save();
                if (!$res) {
                    return response()->json(['mesanje' => 'Error.Latencia en servidor'], 401);
                }
                $idUltimaFactura = turno::where('t_idUsuario', Auth::user()->id)->latest('id')->where('t_idFinal', '!=', null)->where('t_idFinal', '!=', '')->value('t_idFinal') ?? 0;
                if ($tipo == "A")
                    $cantidadFacturas = facturacion::where('ca_idUsu', Auth::user()->id)
                        ->where('fc_tipo', 'v')
                        ->where('id', '>', $idUltimaFactura)
                        ->where(function ($query) {
                            $query->where('fc_estDocFis', 'VERIFICADO')
                                ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
                        })
                        ->count('id');
                else {
                    $cantidadFacturas = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_tipo', 'm')->where(function ($query) {
                        $query->where('fc_estDocFis', 'VERIFICADO')
                            ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
                    })->where('id', '>', $idUltimaFactura)->count('id');
                }
                $response = [
                    "status" => $response->status(),
                    "idFactura" => $facEmitida->idDocumento,
                    "nrofactura" => $fac->fc_numFac,
                    "cantidad" => $cantidadFacturas,
                    "respansePDF" => $responsePDF['archivo'],
                    "tipo" => $tipo,
                ];
                return response()->json($response, 200);
            } else {
                return response()->json(['mesanje' => 'Error.Latencia en servidor'], 401);
            }
        } catch (RequestException $e) {
            // Manejar errores de solicitud HTTP
            if ($e->response) {
                // La solicitud fue realizada, pero el servidor respondió con un código de estado diferente a 2xx
                $status_code = $e->response->status();
                $error_message = $e->response->json()['message'];
                // Hacer algo con el error recibido
                return response()->json(['mensaje' => $error_message], $status_code);
            } else {
                // La solicitud no se pudo realizar debido a un problema de red o de otro tipo
                $error_message = $e->getMessage();
                return response()->json([$error_message], 501);

                // Hacer algo con el error recibido
            }
        } catch (\Exception $e) {
            // Manejar otros errores
            $error_message = $e->getMessage();
            // Hacer algo con el error recibido
            return response()->json(['mensaje' => $error_message], 505);
        }
    }

    public function showPdf($codFactura)
    {
        $urlClick_obtenerPdf = env('ENT_URL') . "clic-core/facturas/";
        try {
            $responsePDF = Http::withToken(
                env('ENT_TOKEN')
            )->withOptions(["verify" => false])->get($urlClick_obtenerPdf . $codFactura . '/pdf');
        } catch (\Throwable $th) {
            return response(['status' => 504], 504);
        }
        if ($responsePDF['codigo'] == 200) {
            $newReimp = new bitacReinPrin();
            $newReimp->id_factura = intval(facturacion::where('fc_idDoc', $codFactura)->latest('created_at')->value('id'));
            $newReimp->bi_fecha = Carbon::now()->format('Y-m-d H:i:s');
            $newReimp->bi_motivo = 'Error de Imprecion.';
            $newReimp->ca_est = 1;
            $newReimp->ca_idUsu = Auth::user()->id;
            $newReimp->ca_tipo = 'create';
            $newReimp->save();
            return response(['status' => 200, 'pdf64' => $responsePDF['archivo']]);
        }
        return response(['status' => 400]);
        // $pdf_1 = $responsePDF['archivo'];
        // $pdfDecodificado = base64_decode($pdf_1);
        // return response($pdfDecodificado)->header('Content-Type', 'application/pdf')
        //     ->header('Content-Disposition', 'inline; filename="NAABOL.pdf"');
    }
}
