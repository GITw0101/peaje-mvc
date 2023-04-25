<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Dompdf\Dompdf;
use App\Models\turno;
use App\Models\facturacion;
use Illuminate\Http\Request;
use App\Models\bitacReinPrin;
use Illuminate\Http\Response;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use App\Http\Requests\StoreturnoRequest;
use App\Http\Requests\UpdateturnoRequest;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Http\Client\Request as ClientRequest;

class TurnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $idUltimaFactura = turno::where('t_idUsuario', Auth::user()->id)->latest('id')->where('t_idFinal', '!=', null)->where('t_idFinal', '!=', '')->value('t_idFinal') ?? 0;
        $facVehiculo = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_tipo', 'v')->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->count('id');
        $facMoto = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_tipo', 'm')->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->count('id');
        $datos = [
            'Tv' =>  intval($facVehiculo),
            'Bv' => intval($facVehiculo) * env('ENT_COSTO_AUTO'),
            'Tm' => intval($facMoto),
            'Bm' => intval($facMoto) * env('ENT_COSTO_MOTO'),
        ];
        return view('turno.turnoHome')->with('datos', $datos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function cierreTurno()
    {
        $idUltimaFactura = turno::where('t_idUsuario', Auth::user()->id)->latest('id')->where('t_idFinal', '!=', null)->where('t_idFinal', '!=', '')->value('t_idFinal') ?? 0;

        $facVehiculo = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_tipo', 'v')->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->count('id');
        $facMoto = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_tipo', 'm')->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->count('id');

        $emitidaPrimera = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->min('id');
        $emitidaUltima = facturacion::where('ca_idUsu', Auth::user()->id)->where('fc_codigo', 200)->where('id', '>', $idUltimaFactura)->max('id');
        $RP = bitacReinPrin::whereBetween('id_factura', [$emitidaPrimera, $emitidaUltima])->pluck('id_factura');
        $datos = [
            'facReim' => $RP,
            'vehiculo' => $facVehiculo,
            'moto' => $facMoto,
        ];
        $make = new turno();
        $make->t_idUsuario = Auth::user()->id;
        $make->t_idFacturaIncio = $emitidaPrimera;
        $make->t_idFinal = $emitidaUltima;
        $make->t_Total = (intval($facVehiculo) * env('ENT_COSTO_AUTO')) + (intval($facMoto) * env('ENT_COSTO_MOTO'));
        $make->ca_est = 1;
        $make->ca_idUsu = Auth::user()->id;
        $make->ca_tipo = 'create';
        $make->t_data = json_encode($datos);
        $res = $make->save();
        if ($res) {
            return response(['estado' => 200, 'data' => $idUltimaFactura], 200);
        }
        return response(['estado' => 400, 'data' => $idUltimaFactura], 401);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function listaTurnos()
    {

        $turnos = turno::where('t_idUsuario', Auth::user()->id)->get();
        foreach ($turnos as $key => $value) {
            $datos = json_decode($value->t_data);
            $turnos[$key]['vehiculo'] = $datos->vehiculo ?? '-';
            $turnos[$key]['moto'] = $datos->moto ?? '-';
            $turnos[$key]['RI'] = (isset($datos->facReim)) ? count($datos->facReim) : 'noData';
            $turnos[$key]['HORA'] = Carbon::parse($value->created_at)->format('d-m-Y h:i');
        }
        return datatables()->of($turnos)->toJson();
    }
    public function repor_1($id, Request $request)
    {
        $turno = turno::where('id', $id)->first();
        $turno_data = json_decode($turno->t_data);
        $user = User::where('id', $turno->ca_idUsu)->value('name');
        // $tiempo = $request->input('tipo');
        $fac_i = facturacion::where('id', $turno->t_idFacturaInicio)->value('fc_numFac');
        $fac_f = facturacion::where('id', $turno->t_idFacturaInicio)->value('fc_numFac');
        $tota_v_TU = $turno_data->vehiculo;
        $tota_m_TU = $turno_data->moto;
        $totalRec = $tota_m_TU + $tota_v_TU;
        $nomPeaje = $turno->peaje ?? '---';

        $data = [
            'fi' => $fac_i,
            'ff' => $fac_f,
            'ta' => $tota_v_TU,
            'tm' => $tota_m_TU,
            'user' => $user,
            'fecha' => Carbon::parse($turno->created_at)->format('d-m-Y h:i:s'),
            'peaje' => $nomPeaje,
            'totalRec' => $totalRec,
        ];
        $pdf = new Dompdf();
        $pdf->loadHtml(view('reporte.reporte_3', $data));
        $pdf->setPaper('A4', 'letter');
        $pdf->render();

        // Generar el archivo PDF y enviarlo como descarga
        return $pdf->stream('archivo.pdf', ['Attachment' => false]);

        $tota_a_TB =
            $tota_m_TU =
            $tota_a_TB =


            $facReimp = [];
        foreach (json_decode($turno->t_data)->facReim as $key => $value) {
        }

        // $turno = turno::where('t_idUsuario', $user)->select('t_idFacturaIncio', 't_idFinal', 't_Total', 't_data', 'create_at')->get();
        // return response()->json(['turno' => $turno]);
    }
}
