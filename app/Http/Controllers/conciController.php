<?php

namespace App\Http\Controllers;

use App\Models\facturacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class conciController extends Controller
{
    public function index()
    {
        return view('conci.home');
    }
    public function filtro_1(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'f1' => 'required',
            'f2' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'NOK'], 401);
        }
        $countObs = 0;
        $countTotal = 0;
        $countPeaje = 0;
        $dataObs = [];
        $facInicial = 0;
        $facFinal = 0;
        DB::connection('sqlsrv_clic')->table('sfe_documento_fiscal as df')
            ->select(
                'df.id',
                'df.numero_factura',
                'ddf.id_sfe_documento_fiscal',
                'df.fecha_emision',
                'df.codigo_integracion',
                'df.cufd',
                'df.cuf',
                'df.monto_total',
                'df.estado_documento_fiscal',
                'ddf.codigo_producto_sfe'
            )
            ->join('sfe_detalle_documento_fiscal  as ddf', 'df.id', 'ddf.id_sfe_documento_fiscal')
            // ->whereDate('df.fecha_emision', '>=', $request->input('f1'))
            // ->whereDate('df.fecha_emision', '<=', $request->input('f2'))
            ->whereBetween('df.fecha_emision', [$request->input('f1'), $request->input('f2').'23:59'])
            ->where(function ($query) {
                $query->where('ddf.codigo_producto_sfe', '99106')
                    ->orWhere('ddf.codigo_producto_sfe', '99102');
            })
            ->where(function ($query) {
                $query->where('df.estado_documento_fiscal', 'FACTURA_GENERADO')
                    ->orWhere('df.estado_documento_fiscal', 'VERIFICADO');
            })
            ->orderBy('df.id', 'asc')
            ->chunk(500, function ($query) use (&$countObs, &$countTotal, &$dataObs, &$facInicial, &$facFinal, &$countPeaje) {
                foreach ($query as $key => $value) {
                    $f = facturacion::where('fc_numFac', intval($value->numero_factura))->first() ?? '#';
                    $countTotal += 1;
                    ($facInicial == 0) ? $facInicial = $value->numero_factura : $facFinal = $value->numero_factura;
                    if ($f == '#') {
                        $countObs = $countObs + 1;
                        array_push($dataObs, $value);
                    } else {
                        $countPeaje += 1;
                    }
                }
            });
        return response()->json([
            'status' => 'OK',
            'countObs' => $countObs,
            'countTotal' => $countTotal,
            'facInicial' => $facInicial,
            'facFinal' => $facFinal,
            'dataObs' => $dataObs,
            'countPeaje' => $countPeaje,
        ], 200);
    }
}
