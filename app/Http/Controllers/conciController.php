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
        $count = 0;
        $countTotal = 0;
        $dataObs = [];
        $fac1 = DB::connection('sqlsrv_clic')->table('sfe_documento_fiscal as df')
            ->join('sfe_detalle_documento_fiscal  as ddf', 'df.id', 'ddf.id_sfe_documento_fiscal')
            ->whereBetween('df.fecha_emision', ['2023-05-01', '2023-05-30'])
            ->where(function ($query) {
                $query->where('ddf.codigo_producto_sfe', '99106')
                    ->orWhere('ddf.codigo_producto_sfe', '99102');
            })
            // ->where('df.id', '<', '212400')
            ->orderBy('df.id', 'asc')
            ->chunk(500, function ($query) use (&$count, &$dataObs, &$countTotal) {
                foreach ($query as $key => $value) {
                    $f = facturacion::where('fc_numFac', intval($value->numero_factura))->first() ?? '#';
                    $countTotal += 1;
                    if ($f == '#') {
                        $count = $count + 1;
                        array_push($dataObs, $value);
                    }
                }
            });



        // return datatables()->toJson($fac1);
        return response()->json(['status' => 'OK', 'data' => $count, 'obs' => $dataObs, 'countTotal' => $countTotal], 200);
    }
}
