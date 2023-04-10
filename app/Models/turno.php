<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class turno extends Model
{
    use HasFactory;
    public function query_turnoUser_1($id,Request $request)
    {
        return turno::where('t_idUsuario', $id)->get();
    }
}
