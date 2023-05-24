<?php

namespace App\Http\Controllers;

use App\Models\facturacion;
use App\Models\turno;
use App\Models\User;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class reporteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('tipo', 'desc')->get();

        foreach ($users as $key => $value) {
            $users[$key]['t_monto'] = turno::where('ca_idUsu', $value->id)->whereMonth('created_at', Carbon::now()->format('m'))->pluck('t_Total')->sum();
        }
        $total = 0;
        $moto = 0;
        $auto = 0;
        // $turno=

        $moto = facturacion::where('fc_tipo', 'm')->whereMonth('created_at', Carbon::now()->format('m'))->where(function ($query) {
            $query->where('fc_estDocFis', 'VERIFICADO')
                ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
        })->count() * env('ENT_COSTO_MOTO');
        $auto = facturacion::where('fc_tipo', 'v')->whereMonth('created_at', Carbon::now()->format('m'))->where(function ($query) {
            $query->where('fc_estDocFis', 'VERIFICADO')
                ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
        })->count() * env('ENT_COSTO_AUTO');
        $total = $moto + $auto;
        $data = [
            'users' => $users,
            'total' => $total,
            'moto' => $moto,
            'auto' => $auto
        ];

        return view('reporte.reporteHome')->with('data', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function query_report_t1(Request $request)
    {
        $f1 = Carbon::parse($request->f1)->format('Y-m-d');
        $carriles = turno::whereDate('turnos.created_at', $f1)->groupBy('t_carril')->pluck('t_carril');
        $nombreImagen = "images/naabol.jpg";
        $imagenBase64 = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen));

        if ($request->input('tipo') == 'dia') {
            $turnos = turno::whereDate('turnos.created_at', $f1)
                ->join('users', 'users.id', 'turnos.ca_idUsu')
                ->select('turnos.*', 'users.name')
                ->where(function ($query) {
                    $query
                        ->where('t_estado', false)
                        ->orWhereNull('t_estado')
                        // ->orWhere('t_estado', '')
                    ;
                })
                ->get();
            $totalA = intval(0);
            $totalM = intval(0);
            $totalT = 0;

            foreach ($turnos as $key => $value) {
                $value->id;
                $num_fac_f = facturacion::where('id', intval($value->t_idFinal))->select('created_at', 'fc_numFac')->first();
                $num_fac_i = facturacion::where('id', intval($value->t_idFacturaIncio))->select('created_at', 'fc_numFac', 'id')->first();
                if ($num_fac_f && $num_fac_i) {
                    $turnos[$key]['dato_1'] = ["num" => $num_fac_i->fc_numFac, "fecha" => Carbon::parse($num_fac_i->created_at)->format('d-m-Y H:i')];
                    $turnos[$key]['dato_2'] = ["num" => $num_fac_f->fc_numFac, "fecha" => Carbon::parse($num_fac_f->created_at)->format('d-m-Y H:i')];
                } else {
                    $turnos[$key]['dato_1'] = ["num" => null, "fecha" => null];
                    $turnos[$key]['dato_2'] = ["num" => null, "fecha" => null];
                }

                //todo DIFERENCIAR ENTRE SEREALIZADO Y JSON_ENCODE
                if ($value->t_data[0] == 'a') {
                    $turnos[$key]['data'] = ($value->t_data != null) ? unserialize($value->t_data) : ['vehiculo' => 0, 'moto' => 0];
                    $totalA += $turnos[$key]['data']['vehiculo'] * env('ENT_COSTO_AUTO');
                    $totalM += $turnos[$key]['data']['moto'] * env('ENT_COSTO_MOTO');
                } else {
                    $turnos[$key]['data'] = ($value->t_data != null) ? get_object_vars(json_decode($value->t_data)) : ['vehiculo' => 0, 'moto' => 0];
                    $totalA += $turnos[$key]['data']['vehiculo'] * env('ENT_COSTO_AUTO');
                    $totalM += $turnos[$key]['data']['moto'] * env('ENT_COSTO_MOTO');
                }
                //    return gettype($turnos[$key]['data']);

                $turnos[$key]['hora1'] = Carbon::parse($value->created_at)->format('H:i');
                $turnos[$key]['hora2'] = Carbon::parse($value->updated_at)->format('H:i');
                $totalT += $value->t_Total;
            }
            $data = [
                'turnos' => $turnos,
                'tt' => $totalT,
                'ta' => $totalA,
                'tm' => $totalM,
                'img' => $imagenBase64,
                'fecha' => $f1,
                'carriles' => $carriles,
            ];
            // return view('reporte.reporte_2', $data);
            $pdf = new Dompdf();
            $pdf->loadHtml(view('reporte.reporte_2', $data));
            // $pdf->setPaper('letter', 'letter');
            $pdf->render();

            // Generar el archivo PDF y enviarlo como descarga
            return $pdf->stream('archivo.pdf', ['Attachment' => false]);
        }

        $fecha_1 = Carbon::parse($request->input('f1'))->format('Y-m-d');
        $fecha_2 = Carbon::parse($request->input('f2'))->format('Y-m-d');
        $usu = user::get();
        $turnos = turno::whereBetween('created_at', [$fecha_1, $fecha_2])->get();
        foreach ($usu as $key => $value) {
            $motoU = facturacion::where('ca_idUsu', $value->id)->where('fc_tipo', 'm')->whereDate('created_at', '>=', $fecha_1)->whereDate('created_at', '<=', $fecha_2)->where(function ($query) {
                $query->where('fc_estDocFis', 'VERIFICADO')
                    ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
            })->count();
            $autoU = facturacion::where('ca_idUsu', $value->id)->where('fc_tipo', 'v')->whereDate('created_at', '>=', $fecha_1)->whereDate('created_at', '<=', $fecha_2)->where(function ($query) {
                $query->where('fc_estDocFis', 'VERIFICADO')
                    ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
            })->count();
            $usu[$key]['motoU'] = $motoU;
            $usu[$key]['autoU'] = $autoU;
            $usu[$key]['moto'] = $motoU  * env('ENT_COSTO_MOTO');
            $usu[$key]['auto'] = $autoU  * env('ENT_COSTO_AUTO');
            $usu[$key]['total'] = $usu[$key]['moto'] + $usu[$key]['auto'];
        }
        $total = array();

        $total['tMoto'] = facturacion::where('fc_tipo', 'm')->whereDate('created_at', '>=', $fecha_1)->whereDate('created_at', '<=', $fecha_2)->where(function ($query) {
            $query->where('fc_estDocFis', 'VERIFICADO')
                ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
        })->count() * env('ENT_COSTO_MOTO');
        $total['tAuto'] = facturacion::where('fc_tipo', 'v')->whereDate('created_at', '>=', $fecha_1)->whereDate('created_at', '<=', $fecha_2)->where(function ($query) {
            $query->where('fc_estDocFis', 'VERIFICADO')
                ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
        })->count() * env('ENT_COSTO_AUTO');
        $total['tGen'] = $total['tMoto'] + $total['tAuto'];
        $total['fecha'] = Carbon::parse($request->input('f1'))->format('d-m-Y') . ' a ' . Carbon::parse($request->input('f2'))->format('d-m-Y');

        $nombreImagen = "images/naabol.jpg";
        $imagenBase64 = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen));

        $data = [
            'user' => $usu,
            'total' => $total,
            'img' => $imagenBase64,
        ];

        // return view('reporte.reporte_1',$data);
        $pdf = new Dompdf();
        $pdf->loadHtml(view('reporte.reporte_1', $data));
        $pdf->setPaper('A4', 'letter');
        $pdf->render();

        // Generar el archivo PDF y enviarlo como descarga
        return $pdf->stream('archivo.pdf', ['Attachment' => false]);
    }

    public function query_report_p1(Request $request)
    {
        return view('reporte.reporte_3');
    }
}
