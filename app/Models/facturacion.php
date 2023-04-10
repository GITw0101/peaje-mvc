<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class facturacion extends Model
{
    use HasFactory;
    public function queryDetalle_1(Request $request)
    {
        $tipo = $request->input('tipo');
        $listFact=facturacion::where('fc_respuesta','OK')->get();
        return datatables()->of($listFact)->toJson();

    }
}
