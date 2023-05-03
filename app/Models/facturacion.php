<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use PhpParser\Node\Stmt\TryCatch;

class facturacion extends Model
{
    use HasFactory;
    public function queryDetalle_1($id, Request $request)
    {
        $tipo = $request->input('tipo');
        $turno = turno::find($id);
        $inicio = $turno->t_idFacturaIncio ?? 0;
        $fin = $turno->t_idFinal ?? 0;

        $listFact = facturacion::whereBetween('id', [intval($inicio), intval($fin)])
            ->get();
        return datatables()->of($listFact)->toJson();
    }
    public function query_anularFacuta(Request $request)
    {
        $id = $request->input('id');
        $fac = facturacion::where('id', $id)->first();
        $turnoOrigin = turno::where('id', $fac->fc_idTurnos)->first();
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
        $response = Http::withToken(
            env('ENT_TOKEN')
        )->withOptions(["verify" => false])->post($urlClick, $data);
        $upfac = 0;
        if ($response['codigo'] == 200) {
            $upfac = facturacion::where('id', $id)->update(['fc_estDocFis' => 'ANULADO']);
            if ($turnoOrigin->t_estado == false) {
                $facMoto = facturacion::whereBetween('id', [$turnoOrigin->t_idFacturaIncio, $turnoOrigin->t_idFinal])
                    ->where('fc_tipo', 'm')
                    ->where(function ($query) {
                        $query->where('fc_estDocFis', 'VERIFICADO')
                            ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
                    })
                    ->count();
                $facVehiculo = facturacion::whereBetween('id', [$turnoOrigin->t_idFacturaIncio, $turnoOrigin->t_idFinal])
                    ->where('fc_tipo', 'v')
                    ->where(function ($query) {
                        $query->where('fc_estDocFis', 'VERIFICADO')
                            ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
                    })
                    ->count();
                $RP = bitacReinPrin::whereBetween('id_factura', [$turnoOrigin->t_idFacturaIncio, $turnoOrigin->t_idFinal])->pluck('id_factura');
                $totaBs = ($facMoto * env('ENT_COSTO_MOTO')) + ($facVehiculo * env('ENT_COSTO_AUTO'));
                $metaDat = [
                    'facReim' => $RP,
                    'vehiculo' => $facVehiculo,
                    'moto' => $facMoto,
                ];
                $upTurno = turno::where('id', $fac->fc_idTurnos)->update(['t_data' => json_encode($metaDat), 't_Total' => $totaBs]);
            }
        }
        $estData = [
            'act' => $upfac,
            'estAnu' => $response['codigo'],
            'data' => json_decode($response->body()),
        ];
        return $estData;
    }
}
