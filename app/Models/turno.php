<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class turno extends Model
{
    use HasFactory;
    public function query_turnoUser_1($id, Request $request)
    {
        $data = turno::where('t_idUsuario', $id)->get();
        foreach ($data as $key => $value) {
            $data[$key]['FECHA'] = Carbon::parse($value->created_at)->format('d-m-Y h:i');
            // $data[$key]['t_idFacturaIncio'] = facturacion::where('id', $value->t_idFacturaIncio)->value('fc_numFac') ?? "--";
            $data[$key]['t_idFacturaIncio'] = $value->t_idFacturaIncio ?? "--";
            // $data[$key]['t_idFinal'] = facturacion::where('id', $value->t_idFinal)->value('fc_numFac') ?? "--";
            $data[$key]['t_idFinal'] =  $value->t_idFinal ?? "--";
        }
        return $data;
    }
}
