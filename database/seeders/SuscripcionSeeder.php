<?php

namespace Database\Seeders;

use App\Models\suscripcion;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuscripcionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('suscripcions')->insert([
            'ss_idVehiculo' => 1,
            'ss_fechIn' => Carbon::now(),
            'ss_fechFn' => Carbon::now(),
            'ss_cantDia' => 5,
            'ss_cantUsado' => 0,
            'ss_detRespaldo' => 'F:' . Str::random(3),
            'ca_est' => 1,
            'ca_idUsu' => 1,
            'ca_tipo' => 'create'
        ]);
    }
}
