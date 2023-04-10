<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class facturacion extends Model
{
    use HasFactory;
    public function queryDetalle_1($id, Request $request)
    {
        $tipo = $request->input('tipo');
        $turno = turno::find($id);
        $inicio = $turno->t_idFacturaIncio ?? 0;
        $fin = $turno->t_idFinal ?? 0;

        $listFact = facturacion::where('fc_codigo', 200)
            ->whereBetween('id', [intval($inicio), intval($fin)])
            ->get();
        return datatables()->of($listFact)->toJson();
    }
}
