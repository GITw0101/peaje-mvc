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

       

        $fecha_1 = Carbon::parse($request->input('f1'))->format('Y-m-d');
        $fecha_2 = Carbon::parse($request->input('f2'))->format('Y-m-d');
        $usu = user::get();
        $turnos = turno::whereBetween('turnos.created_at', [$fecha_1, $fecha_2.' 23:59:59'])
            ->join('users as u', 'turnos.ca_idUsu', 'u.id')
            ->select('turnos.*','u.name')
            ->orderBy('ca_idUsu', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
        $totalMoto_1 = 0;
        $totalMoto_2 = 0;
        $totalAuto_1 = 0;
        $totalAuto_2 = 0;
        $totalSind_1 = 0;
        $totalSind_2 = 0;
        foreach ($turnos as $key => $value) {
            $turnos[$key]['fecha_1']=Carbon::parse($value->created_at)->format('d-m-Y');
            if ($value->t_data[0] == 'a') {
                $turnos[$key]['data'] = ($value->t_data != null) ? unserialize($value->t_data) : ['vehiculo' => 0, 'moto' => 0];
                $totalAuto_1 += intval($turnos[$key]['autoCant'] = $turnos[$key]['data']['vehiculo']);
                $totalAuto_2 += intval($turnos[$key]['autoTotal'] = intval($turnos[$key]['data']['vehiculo'] ?? 0) * env('ENT_COSTO_AUTO'));
                $totalMoto_1 += intval($turnos[$key]['motoCant'] = $turnos[$key]['data']['moto']);
                $totalMoto_2 += intval($turnos[$key]['motoTotal'] = intval($turnos[$key]['data']['moto'] ?? 0) * env('ENT_COSTO_MOTO'));
                $totalSind_1 += intval($turnos[$key]['sindCant'] = $turnos[$key]['data']['sind']??0);
                $totalSind_2 += intval($turnos[$key]['sindTotal'] = intval($turnos[$key]['data']['sind'] ?? 0) * env('ENT_COSTO_SIND'));
                
            } else {
                $turnos[$key]['data'] = ($value->t_data != null) ? get_object_vars(json_decode($value->t_data)) : ['vehiculo' => 0, 'moto' => 0];
                $totalAuto_1 += intval($turnos[$key]['autoCant'] = $turnos[$key]['data']['vehiculo']);
                $totalAuto_2 += intval($turnos[$key]['autoTotal'] = intval($turnos[$key]['data']['vehiculo'] ?? 0) * env('ENT_COSTO_AUTO'));
                $totalMoto_1 += intval($turnos[$key]['motoCant'] = $turnos[$key]['data']['moto']);
                $totalMoto_2 += intval($turnos[$key]['motoTotal'] = intval($turnos[$key]['data']['moto'] ?? 0) * env('ENT_COSTO_MOTO'));
                $totalSind_1 += intval($turnos[$key]['sindCant'] = $turnos[$key]['data']['sind']??0);
                $totalSind_2 += intval($turnos[$key]['sindTotal'] = intval($turnos[$key]['data']['sind'] ?? 0) * env('ENT_COSTO_SIND'));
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
            'TS_1' => $totalSind_1,
            'TS_2' => $totalSind_2,
            'TOTALBS' => ($totalAuto_2 + $totalMoto_2 +$totalSind_2 )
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
