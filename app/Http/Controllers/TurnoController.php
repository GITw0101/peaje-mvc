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
use PhpParser\Node\Stmt\Return_;

class TurnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estadoTurno = turno::where('t_estado', true)->where('t_idUsuario', Auth::user()->id)->count() ?? 0;
        $dataTurno = ($estadoTurno > 0) ? turno::where('t_idUsuario', Auth::user()->id)->latest('id')->first() : '';

        $idUltimaFactura = turno::where('t_idUsuario', Auth::user()->id)
            ->latest('id')->where('t_idFinal', '!=', null)
            ->where('t_idFinal', '!=', '')
            ->value('t_idFinal') ?? 0;
        $facVehiculo = facturacion::where('ca_idUsu', Auth::user()->id)
            ->where('fc_tipo', 'v')
            ->where('id', '>', $idUltimaFactura)
            ->where(function ($query) {
                $query->where('fc_estDocFis', 'VERIFICADO')
                    ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
            })
            ->count('id') ?? 0;
        $facMoto = facturacion::where('ca_idUsu', Auth::user()->id)
            ->where('fc_tipo', 'm')
            ->where('id', '>', $idUltimaFactura)
            ->where(function ($query) {
                $query->where('fc_estDocFis', 'VERIFICADO')
                    ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
            })
            ->count('id') ?? 0;


        $estVehi = ($facMoto + $facVehiculo  > 0) ? ($facVehiculo / ($facVehiculo + $facMoto)) * 100 : 0;
        $estMoto = ($facMoto + $facVehiculo  > 0) ? ($facMoto / ($facVehiculo + $facMoto)) * 100 : 0;
        $est = [
            'v_est' => $estVehi, 'm_est' => $estMoto
        ];

        $datos = [
            'Tv' =>  intval($facVehiculo),
            'Bv' => intval($facVehiculo) * env('ENT_COSTO_AUTO'),
            'Tm' => intval($facMoto),
            'Bm' => intval($facMoto) * env('ENT_COSTO_MOTO'),
            'estadoTuno' => $estadoTurno,
            'dataTuno' => $dataTurno,
            'EST' => $est,
        ];
        return view('turno.turnoHome')->with('datos', $datos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function inicioTurno(Request $request)
    {
        $verTurno = turno::where('t_estado', true)->where('t_idUsuario', Auth::user()->id)->count();
        if ($verTurno != 0) {
            return response(['estado' => 400, 'mesage' => 'Turno ya iniciado', 'cod' => 2], 401);
        }
        $datos = [
            'facReim' => [],
            'vehiculo' => '',
            'moto' => '',
        ];
        $make = new turno();
        $make->t_idUsuario = Auth::user()->id;
        $make->t_idFacturaIncio = null;
        $make->t_idFinal = null;
        $make->t_Total =  null;
        $make->t_data = json_encode($datos);
        $make->t_carril = $request->input('carril');
        $make->t_estado = true;
        $make->ca_est = 1;
        $make->ca_idUsu = Auth::user()->id;
        $make->ca_tipo = 'create';
        $res = $make->save();
        if ($res) {
            return response(['estado' => 200, 'mensaje' => 'Turno Iniciado'], 200);
        }
        return response(['estado' => 400, 'data' => 'Error de registro'], 401);
    }
    public function cierreTurno(Request $request)
    {
        $verTurno = turno::where('t_idUsuario', Auth::user()->id)->latest('id')->select('id', 't_estado')->first();
        if ($verTurno['t_estado'] != true) {
            return response(['estado' => 400, 'mesage' => 'Incie Turno', 'cod' => 2], 401);
        }
        $idUltimaFactura = turno::where('t_idUsuario', Auth::user()->id)->latest('id')->where('t_idFinal', '!=', null)->where('t_idFinal', '!=', '')->value('t_idFinal') ?? 0;


        $emitidaPrimera = facturacion::where('ca_idUsu', Auth::user()->id)
            ->where('id', '>', $idUltimaFactura)
            ->min('id');
        $emitidaUltima = facturacion::where('ca_idUsu', Auth::user()->id)
            ->where('id', '>', $idUltimaFactura)
            ->max('id');
        $facVehiculo = facturacion::where('ca_idUsu', Auth::user()->id)
            ->where('fc_tipo', 'v')
            ->where('id', '>', $idUltimaFactura)
            ->where(function ($query) {
                $query->where('fc_estDocFis', 'VERIFICADO')
                    ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
            })
            ->count('id');
        $facMoto = facturacion::where('ca_idUsu', Auth::user()->id)
            ->where('fc_tipo', 'm')
            ->where('fc_idTurnos', '=',  $verTurno['id']) 
            ->where(function ($query) {
                $query->where('fc_estDocFis', 'VERIFICADO')
                    ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
            })
            ->count('id');
        $facSind = facturacion::where('ca_idUsu', Auth::user()->id)
            ->where('fc_tipo', 's')
            ->where('fc_idTurnos', '=',  $verTurno['id'])   
            ->where(function ($query) { 
                $query->where('fc_estDocFis', 'VERIFICADO')
                    ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
            })
            ->count('id');
        $facSind = facturacion::where('ca_idUsu', Auth::user()->id)
            ->where('fc_tipo', 's')
            ->where('fc_idTurnos', '=',  $verTurno['id']) 
            ->where(function ($query) {
                $query->where('fc_estDocFis', 'VERIFICADO')
                    ->orWhere('fc_estDocFis', 'FACTURA_GENERADO');
            })
            ->count('id');
        $RP = bitacReinPrin::whereBetween('id_factura', [$emitidaPrimera, $emitidaUltima])
            ->pluck('id_factura');
        $datos = [
            'facReim' => $RP,
            'vehiculo' => $facVehiculo,
            'moto' => $facMoto,
            'sind'=>$facSind,
        ];
        $make =  turno::find($verTurno['id']);
        // $make->t_idUsuario = Auth::user()->id;
        $make->t_idFacturaIncio = $emitidaPrimera;
        $make->t_idFinal = $emitidaUltima;
        $make->t_Total = (intval($facVehiculo) * env('ENT_COSTO_AUTO')) + (intval($facMoto) * env('ENT_COSTO_MOTO')) + (intval($facSind)*env('ENT_COSTO_SIND'));
        $make->ca_est = 1;
        $make->ca_idUsu = Auth::user()->id;
        $make->ca_tipo = 'create';
        $make->t_data = json_encode($datos);
        // $make->t_carril = $request->input('carril');
        $make->t_estado = false;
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

        $turnos = turno::where('t_idUsuario', Auth::user()->id)
            ->get();
        foreach ($turnos as $key => $value) {
            if ($value->t_data[0] == 'a') {
                $turno_data = unserialize($value->t_data);
            } else {
                $turno_data = get_object_vars(json_decode($value->t_data));
            }
            $turnos[$key]['vehiculo'] = $turno_data['vehiculo'] ?? '-';
            $turnos[$key]['moto'] = $turno_data['moto'] ?? '-';
            $turnos[$key]['sind'] = $turno_data['sind'] ?? '-';
            $turnos[$key]['RI'] = (isset($turno_data['facReim'])) ? count($turno_data['facReim']) : 'noData';
            $turnos[$key]['HORA'] = Carbon::parse($value->created_at)->format('d-m-Y H:i');
            $turnos[$key]['HORA_2'] = Carbon::parse($value->updated_at)->format('d-m-Y H:i');
            $turnos[$key]['fac_i'] = facturacion::where('id', $value->t_idFacturaIncio)->value('fc_numFac');
            $turnos[$key]['fac_f'] = facturacion::where('id', $value->t_idFinal)->value('fc_numFac');
        }
        return datatables()->of($turnos)->toJson();
    }
    public function repor_1($id)
    {
        $turno = turno::where('id', $id)->first();


        if ($turno->t_data[0] == 'a') {
            $turno_data = unserialize($turno->t_data);
        } else {
            $turno_data = get_object_vars(json_decode($turno->t_data));
        }

        $user = User::where('id', $turno->ca_idUsu)->value('name');
        // $tiempo = $request->input('tipo');
        $fac_i = facturacion::where('id', intval($turno->t_idFacturaIncio))->value('fc_numFac');
        $fac_f = facturacion::where('id', intval($turno->t_idFinal))->value('fc_numFac');
        $tota_v_TU = $turno_data['vehiculo'];
        $tota_m_TU = $turno_data['moto'];
        $tota_s_TU = $turno_data['sind']??0;
        $totalRec = $tota_m_TU + $tota_v_TU + $tota_s_TU;
        $carril = $turno->t_carril ?? '---';

        if (isset($turno_data['facReim'])) {
            $listReim = bitacReinPrin::whereIn('id_factura', $turno_data['facReim'])
                ->join('facturacions as f', 'f.id', 'id_factura')
                ->select('bitac_rein_prins.*', 'f.fc_numFac', 'f.fc_tipo')
                ->get();
            foreach ($listReim as $key => $value) {
                $listReim[$key]['hora'] = Carbon::parse($value->created_at)->format('H:i:s');
                $listReim[$key]['tipoFac'] = ($value->fc_tipo == 'v') ? 'Auto' : 'Moto';
            }
        } else {
            $listReim = 'noData';
        }


        $data = [
            'fi' => $fac_i,
            'ff' => $fac_f,
            'ta' => $tota_v_TU,
            'tm' => $tota_m_TU,
            'ts' => $tota_s_TU,
            'user' => $user,
            'fecha' => Carbon::parse($turno->created_at)->format('d-m-Y h:i:s'),
            'cr' => $carril,
            'totalRec' => $totalRec,
            'RI' => (isset($turno_data['facReim'])) ? count($turno_data['facReim']) : 'noData',
            'LRI' =>  $listReim,
        ];
        // return view('reporte.reporte_3',$data);
        $pdf = new Dompdf();
        $pdf->loadHtml(view('reporte.reporte_3', $data));
        // $pdf->set_margin(0);
        $pdf->set_paper(array(0, 0, 200, 1000), 'portrait');
        // $pdf->setOptions([
        //     'autoScriptToSize' => true,
        // ]);
        $pdf->render();
        // Generar el archivo PDF y enviarlo como descarga
        //  $pdf->stream('NaabolReporte.pdf', ['Attachment' => false]);
        return base64_encode($pdf->output());
    }
}
