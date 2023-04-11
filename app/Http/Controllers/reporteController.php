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
        $users = User::get();

        foreach ($users as $key => $value) {
            $users[$key]['t_monto'] = turno::where('ca_idUsu', $value->id)->pluck('t_Total')->sum();
        }
        $total = 0;
        $moto = 0;
        $auto = 0;
        // $turno=


        $moto = facturacion::where('fc_codigo', 200)->where('fc_tipo', 'm')->count() * env('ENT_COSTO_MOTO');
        $auto = facturacion::where('fc_codigo', 200)->where('fc_tipo', 'v')->count() * env('ENT_COSTO_AUTO');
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
        if ($request->input('tipo') == 'dia') {
            $turnos = turno::join('users', 'users.id', 'turnos.ca_idUsu')->select('turnos.*', 'users.name')->get();
            $totalA = intval(0);
            $totalM = intval(0);
            $totalT = intval(0);
            foreach ($turnos as $key => $value) {
                $turnos[$key]['data'] = unserialize($value->t_data)?? ['vehiculo' => 0, 'moto' => 0];
                $dat = unserialize($value->t_data) ?? ['vehiculo' => 0, 'moto' => 0];
                // $totalA = $totalA + (intval($turnos[$key]['data']['vehiculo']) ?? 0);
                // $totalM = $totalM + (intval($turnos[$key]['data']['moto']) ?? 0);
                // $totalT = $totalT + (intval($value->t_Total) ?? 0);
            }
            return $turnos;


            $data = ['turnos' => $turnos, 'tt' => $totalT, 'ta' => $totalA, 'tm' => $totalM];
            $pdf = new Dompdf();
            $pdf->loadHtml(view('reporte.reporte_2', $data));
            $pdf->setPaper('A4', 'letter');
            $pdf->render();

            // Generar el archivo PDF y enviarlo como descarga
            return $pdf->stream('archivo.pdf', ['Attachment' => false]);
        }












        $fecha_1 = Carbon::parse($request->input('f1'))->format('Y-m-d');
        $fecha_2 = Carbon::parse($request->input('f2'))->format('Y-m-d');
        $usu = user::get();
        foreach ($usu as $key => $value) {
            $usu[$key]['motoU'] = facturacion::where('fc_codigo', 200)->where('fc_tipo', 'm')->where('ca_idUsu', $value->id)->whereBetween('created_at', [$fecha_1, $fecha_2])->count();
            $usu[$key]['autoU'] = facturacion::where('fc_codigo', 200)->where('fc_tipo', 'v')->where('ca_idUsu', $value->id)->whereBetween('created_at', [$fecha_1, $fecha_2])->count();
            $usu[$key]['moto'] = facturacion::where('fc_codigo', 200)->where('fc_tipo', 'm')->where('ca_idUsu', $value->id)->whereBetween('created_at', [$fecha_1, $fecha_2])->count() * env('ENT_COSTO_MOTO');
            $usu[$key]['auto'] = facturacion::where('fc_codigo', 200)->where('fc_tipo', 'v')->where('ca_idUsu', $value->id)->whereBetween('created_at', [$fecha_1, $fecha_2])->count() * env('ENT_COSTO_AUTO');
            $usu[$key]['total'] = $usu[$key]['moto'] + $usu[$key]['auto'];
        }
        $total = array();

        $total['tMoto'] = facturacion::where('fc_codigo', 200)->where('fc_tipo', 'm')->whereBetween('created_at', [$fecha_1, $fecha_2])->count() * env('ENT_COSTO_MOTO');
        $total['tAuto'] = facturacion::where('fc_codigo', 200)->where('fc_tipo', 'v')->whereBetween('created_at', [$fecha_1, $fecha_2])->count() * env('ENT_COSTO_AUTO');
        $total['tGen'] = $total['tMoto'] + $total['tAuto'];
        $total['fecha'] = Carbon::parse($request->input('f1'))->format('d-m-Y') . ' a ' . Carbon::parse($request->input('f2'))->format('d-m-Y');

        $data = [
            'user' => $usu,
            'total' => $total,
        ];

        // return view('reporte.reporte_1',$data);
        $pdf = new Dompdf();
        $pdf->loadHtml(view('reporte.reporte_1', $data));
        $pdf->setPaper('A4', 'letter');
        $pdf->render();

        // Generar el archivo PDF y enviarlo como descarga
        return $pdf->stream('archivo.pdf', ['Attachment' => false]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
