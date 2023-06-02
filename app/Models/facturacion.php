<?php

namespace App\Models;

use Dompdf\Dompdf;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Validator;

class facturacion extends Model
{
    use HasFactory;
    public function queryDetalle_1($id, Request $request)
    {
        if ($id == 'carga') {
            return [];
        }
        $tipo = $request->input('tipo');
        $turno = turno::find($id);
        $inicio = $turno->t_idFacturaIncio ?? 0;
        $fin = $turno->t_idFinal ?? 0;
        $user = $turno->ca_idUsu;

        $listFact = facturacion::where('facturacions.ca_idUsu', $user)
            // ->whereBetween('id', [intval($inicio), intval($fin)])
            // ->lefjoin('users as u', 'facturacions.ca_idUsu', 'u.id')
            ->where('facturacions.fc_idTurnos', $turno->id)
            ->get();
        return datatables()->of($listFact)->toJson();
    }
    public function query_anularFacuta(Request $request)
    {
        $id = $request->input('id');
        $fac = facturacion::where('id', $id)->first();
        $turnoOrigin = turno::where('id', $fac->fc_idTurnos)->latest('created_at')->first() ?? null;
        if (
            $turnoOrigin == null
        ) {
            return response()->json(['status' => 'NOK', 'message' => 'Factura exede limite'], 200);
        }
        $urlClick = env('ENT_URL') . "clic-core/facturas/anular";
        $sucursal = env('ENT_SUCURSAL');
        $datosGenerales = [
            "nitEmisor" => "419945029",
            "sucursalEmisor" =>  $sucursal,
            "puntoVentaEmisor" => null,
            "canalFacturacion" => "core",
        ];
        $documentoFiscal = [
            "codigoIntegracion" => $fac->fc_codIntegracion,
            "cuf" => $fac->fc_cuf,
            "codigoMotivo" => 1,
        ];
        $data = [
            "datosGenerales" => $datosGenerales,
            "documentoFiscal" => $documentoFiscal,
        ];
        try {
            $response = Http::withToken(
                env('ENT_TOKEN')
            )->withOptions(["verify" => false])->post($urlClick, $data);
            $data = json_decode($response);
            if ($response->status() == 200) {
                if ($turnoOrigin->t_estado == true) {
                    $upfac = facturacion::where('id', $id)->update(['fc_estDocFis' => 'ANULADO']);
                    return response()->json(['status' => 'OK', 'messaje' => 'Factura Anulada', 'body' => $response->body()], $response->status());
                }
                if ($turnoOrigin->fc_itTurno == false) {
                    $upfac = facturacion::where('id', $id)->update(['fc_estDocFis' => 'ANULADO']);

                    $facMoto = facturacion::where('ca_idUsu', $turnoOrigin->t_idUsuario)
                        ->whereBetween('id', [$turnoOrigin->t_idFacturaIncio, $turnoOrigin->t_idFinal])
                        ->where('fc_tipo', 'm')
                        ->where(function ($query) {
                            $query->where('fc_estDocFis', 'VERIFICADO')
                                ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
                        })
                        ->count();

                    $facVehiculo = facturacion::where('ca_idUsu', $turnoOrigin->t_idUsuario)
                        ->whereBetween('id', [$turnoOrigin->t_idFacturaIncio, $turnoOrigin->t_idFinal])
                        ->where('fc_tipo', 'v')
                        ->where(function ($query) {
                            $query->where('fc_estDocFis', 'VERIFICADO')
                                ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
                        })
                        ->count();

                    $RP = bitacReinPrin::where('ca_idUsu', $turnoOrigin->t_idUsuario)
                        ->whereBetween('id_factura', [$turnoOrigin->t_idFacturaIncio, $turnoOrigin->t_idFinal])->pluck('id_factura');
                    $totaBs = ($facMoto * env('ENT_COSTO_MOTO')) + ($facVehiculo * env('ENT_COSTO_AUTO'));
                    $metaDat = [
                        'facReim' => $RP,
                        'vehiculo' => $facVehiculo,
                        'moto' => $facMoto,
                    ];
                    $upTurno = turno::where('id', $fac->fc_idTurnos)->update(['t_data' => json_encode($metaDat), 't_Total' => $totaBs]);
                    return response()->json(['status' => 'OK', 'message' => 'Factura Anulada, Turno Actualizado'], 200);
                }
                if ($turnoOrigin->fc_itTurno == null) {
                    return response()->json(['status' => 'NOK', 'message' => 'Factura exede limite'], 200);
                }
            }
        } catch (\Throwable $th) {
            return response()->json(['estatus' => 501, 'message' => 'ERROR! COMUNIQUESE CON SISTEMAS'], 501);
        }
    }
    public function query_show_fac_anuladas(Request $request)
    {
        try {
            $data = facturacion::where('fc_estDocFis', 'ANULADO')->whereBetween('fc_fechaEmi', [$request->input('fi'), $request->input('ff')])->get();
        } catch (\Throwable $th) {
            return response()->json(['status' => 'NOK', 'message' => 'Error de consulta'], 404);
        }

        $pdf = new Dompdf();
        $pdf->loadHtml(view('reporte.reporte_4', ['data' => $data]));
        // $pdf->set_margin(0);
        $pdf->set_paper('letter', 'portrait');
        // $pdf->setOptions([
        //     'autoScriptToSize' => true,
        // ]);
        $pdf->render();
        // Generar el archivo PDF y enviarlo como descarga
        //  $pdf->stream('NaabolReporte.pdf', ['Attachment' => false]);
        $pdfBase64 = base64_encode($pdf->output());
        return response()->json(['status' => 'OK', 'pdf' => $pdfBase64], 200);
    }
    public function query_fatData(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'FN' => 'required|numeric',
        ]);
        if ($validate->fails()) {
            return response()->json(['status' => 'NOK', 'mesaje' => $validate->errors()], 401);
        }
        try {
            $factura = facturacion::where('fc_numFac', $request->input('FN'))
                ->leftJoin('turnos', 'facturacions.fc_idTurnos', '=', DB::raw('CAST(turnos.id AS VARCHAR)'))
                ->first()??'No Data';


            return response()->json(['status' => 'OK', 'data' => $factura]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'NOK', 'mesaje' => $th], 401);
        }
    }
}
