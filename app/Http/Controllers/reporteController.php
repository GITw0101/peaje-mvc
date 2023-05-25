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
        $turnos = turno::whereBetween('turnos.created_at', [$fecha_1, $fecha_2])
            ->join('users as u', 'turnos.ca_idUsu', 'u.id')
            ->select('turnos.*','u.name')
            ->orderBy('ca_idUsu', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
        $totalMoto_1 = 0;
        $totalMoto_2 = 0;
        $totalAuto_1 = 0;
        $totalAuto_2 = 0;
        foreach ($turnos as $key => $value) {
            if ($value->t_data[0] == 'a') {
                $turnos[$key]['data'] = ($value->t_data != null) ? unserialize($value->t_data) : ['vehiculo' => 0, 'moto' => 0];
                $totalAuto_1 += intval($turnos[$key]['autoCant'] = $turnos[$key]['data']['vehiculo']);
                $totalAuto_2 += intval($turnos[$key]['autoTotal'] = intval($turnos[$key]['data']['vehiculo'] ?? 0) * env('ENT_COSTO_AUTO'));
                $totalMoto_1 += intval($turnos[$key]['motoCant'] = $turnos[$key]['data']['moto']);
                $totalMoto_2 += intval($turnos[$key]['motoTotal'] = intval($turnos[$key]['data']['moto'] ?? 0) * env('ENT_COSTO_MOTO'));
            } else {
                $turnos[$key]['data'] = ($value->t_data != null) ? get_object_vars(json_decode($value->t_data)) : ['vehiculo' => 0, 'moto' => 0];
                $totalAuto_1 += intval($turnos[$key]['autoCant'] = $turnos[$key]['data']['vehiculo']);
                $totalAuto_2 += intval($turnos[$key]['autoTotal'] = intval($turnos[$key]['data']['vehiculo'] ?? 0) * env('ENT_COSTO_AUTO'));
                $totalMoto_1 += intval($turnos[$key]['motoCant'] = $turnos[$key]['data']['moto']);
                $totalMoto_2 += intval($turnos[$key]['motoTotal'] = intval($turnos[$key]['data']['moto'] ?? 0) * env('ENT_COSTO_MOTO'));
            }
        }
        $data = [
            'user' => '12345',
            'Turnos' => $turnos,
            'img' => $imagenBase64,
            'fecha' => Carbon::now()->format('m/d/Y h:i'),
            'fechaParametros' => Carbon::parse($fecha_1)->format('d/m/Y') . ' - ' . Carbon::parse($fecha_2)->format('d/m/Y'),
            'TA_1' => $totalAuto_1,
            'TA_2' => $totalAuto_2,
            'TM_1' => $totalMoto_1,
            'TM_2' => $totalMoto_2,
            'TOTALBS' => ($totalAuto_2 + $totalMoto_2)
        ];
        // return view('reporte.reporte_1',$data);
        $pdf = new Dompdf();
        $pdf->loadHtml(view('reporte.reporte_1', $data));
        $pdf->setPaper('letter', 'letter');
        $pdf->render();
        // Generar el archivo PDF y enviarlo como descarga
        return $pdf->stream('archivo.pdf', ['Attachment' => false]);
    }
    public function query_report_p1(Request $request)
    {
        return view('reporte.reporte_3');
    }
}
