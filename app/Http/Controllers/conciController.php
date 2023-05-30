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
        $dataObs = [];
        $fac1 = DB::connection('sqlsrv_clic')->table('sfe_documento_fiscal as df')
            ->join('sfe_detalle_documento_fiscal  as ddf', 'df.id', 'ddf.id_sfe_documento_fiscal')
            ->whereBetween('df.fecha_emision', ['2023-05-01', '2023-05-02'])
            ->where(function ($query) {
                $query->where('ddf.codigo_producto_sfe', '99106')
                    ->orWhere('ddf.codigo_producto_sfe', '99102');
            })
            ->orderBy('df.id', 'asc')
            ->chunk(500, function ($query) use (&$count, &$dataObs) {
                foreach ($query as $key => $value) {
                    $count = $count + 1;
                    // $f = facturacion::where('fc_numFac', intval($value->numero_factura))->first() ?? '#';
                    // if ($f == '#') {
                    //     array_push($dataObs, $value);
                    // }
                }
            });




        return response()->json(['status' => 'OK', 'data' => $count, 'obs' => $dataObs], 200);
    }
}
