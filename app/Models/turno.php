<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\Console\Input\Input;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class turno extends Model
{
    use HasFactory;
    public function query_turnoUser_1($id, Request $request)
    {
        $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $data = turno::where('t_idUsuario', $id)->orderBy('created_at', 'desc')->get();
        // $usuarioData = $data[0];
        $array_moto = array();
        $array_auto = array();
        $array_turno = array();
        $moto = 0;
        $vehiculo = 0;
        foreach ($data as $key => $value) {
            // $moto = json_decode($value->t_data)->moto;
            $data[$key]['FECHA'] = Carbon::parse($value->created_at)->format('d-m-Y H:i');
            // $data[$key]['t_idFacturaIncio'] = facturacion::where('id', $value->t_idFacturaIncio)->value('fc_numFac') ?? "--";
            $data[$key]['t_idFacturaIncio'] = facturacion::where('id', intval($value->t_idFacturaIncio))->value('fc_numFac') ?? "--";
            // $data[$key]['t_idFinal'] = facturacion::where('id', $value->t_idFinal)->value('fc_numFac') ?? "--";
            $data[$key]['t_idFinal'] = facturacion::where('id', intval($value->t_idFinal))->value('fc_numFac') ?? "--";

            //todo DIFERENCIAR ENTRE SEREALIZADO Y JSON_ENCODE
            if ($value->t_data[0] == 'a') {
                $turnos[$key]['data'] = ($value->t_data != null) ? unserialize($value->t_data) : ['vehiculo' => 0, 'moto' => 0];
            } else {
                $turnos[$key]['data'] = ($value->t_data != null) ? get_object_vars(json_decode($value->t_data)) : ['vehiculo' => 0, 'moto' => 0];
            }
            $moto = ($turnos[$key]['data']['moto'] ?? 0) * (env('ENT_COSTO_MOTO') ?? 1);
            $vehiculo = ($turnos[$key]['data']['vehiculo'] ?? 0) * (env('ENT_COSTO_AUTO') ?? 1);

            $data[$key]['datmoto'] = ($turnos[$key]['data']['moto'] ?? 0) . '-> Bs.- ' . $moto;
            $data[$key]['datauto'] = ($turnos[$key]['data']['vehiculo'] ?? 0) . '-> Bs.- ' . $vehiculo;
            $turno_i = 'T-' . $value->id . ' | ' .
                Carbon::parse($value->created_at)->format('d') . '-' .
                $meses[Carbon::parse($value->created_at)->format('m') - 1];
            $data[$key]['id2'] = $turno_i;
            array_push($array_moto, $moto);
            array_push($array_auto, $vehiculo);
            array_push($array_turno, $turno_i);
        }
        return ['turnos' => $data, 'moto' => $array_moto, 'auto' => $array_auto, 'turno_i' => $array_turno];
    }
    public function query_searchFac(Request $request)
    {
        $factura = facturacion::where('fc_numFac', $request->Input('num'))
            // ->whereDate('facturacions.created_at', $request->input('fec'))
            ->join('users as u', 'u.id', 'facturacions.ca_idUsu')
            // ->leftJoin('turnos as t', 'facturacions.fc_idTurnos', 't.id')
            // ->leftJoin("turnos as t", DB::raw('CAST(facturacions.fc_idTurnos AS varchar) = t.id'))
            ->leftJoin('turnos', 'facturacions.fc_idTurnos', '=', DB::raw('CAST(turnos.id AS VARCHAR)'))
            ->select('facturacions.*', 'u.name','u.CodUser')
            ->first()
            ?? 'no-data';
        return response(['data' => $factura], 200);
    }
}
