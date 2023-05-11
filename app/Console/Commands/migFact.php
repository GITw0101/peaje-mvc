<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class migFact extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'peaje:mig-fact';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::connection('pgsql_ori')->table('facturacions')
            ->orderBy('id', 'asc')
            ->chunk(5000, function ($fac) {
                foreach ($fac as $key => $value) {
                    DB::connection('sqlsrv')->table('facturacions')->insert([
                        'fc_id' => $value->id,
                        'fc_codigo' => $value->fc_codigo,
                        'fc_respuesta' => $value->fc_respuesta,
                        'fc_mensaje' => $value->fc_mensaje,
                        'fc_urlDoc' => $value->fc_urlDoc,
                        'fc_idDoc' => $value->fc_idDoc,
                        'fc_leyenda' => $value->fc_leyenda,
                        'fc_tipoEmision' => $value->fc_tipoEmision,
                        'fc_tipoEmiDesc' => $value->fc_tipoEmiDesc,
                        'fc_cuf' => $value->fc_cuf,
                        'fc_cufd' => $value->fc_cufd,
                        'fc_cuis' => $value->fc_cuis,
                        'fc_numFac' => $value->fc_numFac,
                        'fc_fechaEmi' => $value->fc_fechaEmi,
                        'fc_estDocFis' => $value->fc_estDocFis,
                        'fc_docRecepSin' => $value->fc_docRecepSin,
                        'fc_codIntegracion' => $value->fc_codIntegracion,
                        'fc_urlSin' => $value->fc_urlSin,
                        'fc_idCliente' => $value->fc_idCliente,
                        'fc_idTurnos' => $value->fc_idTurnos,
                        'fc_data' => $value->fc_data,
                        'fc_tipo' => $value->fc_tipo,
                        'ca_est' => $value->ca_est,
                        'ca_idUsu' => $value->ca_idUsu,
                        'ca_tipo' => $value->ca_tipo,
                        'created_at' => $value->created_at,
                        'updated_at' => $value->updated_at,
                    ]);
                }
            });
    }
}
