<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class turno extends Model
{
    use HasFactory;
    public function query_turnoUser_1($id, Request $request)
    {
        $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $data = turno::where('t_idUsuario', $id)->get();
        $array_moto = array();
        $array_auto = array();
        $array_turno = array();
        foreach ($data as $key => $value) {
            $data[$key]['FECHA'] = Carbon::parse($value->created_at)->format('d-m-Y H:i');
            // $data[$key]['t_idFacturaIncio'] = facturacion::where('id', $value->t_idFacturaIncio)->value('fc_numFac') ?? "--";
            $data[$key]['t_idFacturaIncio'] = facturacion::where('id', intval($value->t_idFacturaIncio))->value('fc_numFac') ?? "--";
            // $data[$key]['t_idFinal'] = facturacion::where('id', $value->t_idFinal)->value('fc_numFac') ?? "--";
            $data[$key]['t_idFinal'] = facturacion::where('id', intval($value->t_idFinal))->value('fc_numFac') ?? "--";
            $moto = unserialize($value->t_data)['moto'] * env('ENT_COSTO_MOTO') ?? 0;
            $vehiculo = unserialize($value->t_data)['vehiculo'] * env('ENT_COSTO_AUTO') ?? 0;
            $turno_i = 'T-' . $value->id . ':' .
                Carbon::parse($value->created_at)->format('d') . '-' .
                $meses[Carbon::parse($value->created_at)->format('m') - 1];
            array_push($array_moto, $moto);
            array_push($array_auto, $vehiculo);
            array_push($array_turno, $turno_i);
        }


        return ['turnos' => $data, 'moto' => $array_moto, 'auto' => $array_auto, 'turno_i' => $array_turno];
    }
}
