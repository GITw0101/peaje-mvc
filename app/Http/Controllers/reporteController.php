<?php

namespace App\Http\Controllers;

use App\Models\turno;
use App\Models\User;
use Illuminate\Http\Request;
use Dompdf\Dompdf;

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

        foreach (turno::get() as $key => $value) {
            $total += $value->t_Total ?? 0;
            $moto += ((unserialize($value->t_data))['moto'] ?? 0) * env('ENT_COSTO_MOTO');
            $auto += ((unserialize($value->t_data))['vehiculo'] ?? 0) * env('ENT_COSTO_AUTO');
        }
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
        $pdf = new Dompdf();
        $pdf->loadHtml(view('reporte.reporte_1')->render());

        // Opcional: Establecer opciones de configuración (márgenes, tamaño de papel, etc.)
        $pdf->setPaper('A4', 'portrait');

        // Generar el archivo PDF y enviarlo como descarga
        return $pdf->stream('archivo.pdf',['Attachment' => false]);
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
