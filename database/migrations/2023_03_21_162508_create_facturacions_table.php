<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('facturacions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->integer('fc_codigo')->nullable();
            $table->string('fc_respuesta')->nullable();
            $table->string('fc_mensaje')->nullable();
            $table->string('fc_urlDoc')->nullable();
            $table->integer('fc_idDoc')->nullable();
            $table->longText('fc_leyenda')->nullable();
            $table->integer('fc_tipoEmision')->nullable();
            $table->string('fc_tipoEmiDesc')->nullable();
            $table->string('fc_cuf')->nullable();
            $table->string('fc_cufd')->nullable();
            $table->string('fc_cuis')->nullable();
            $table->integer('fc_numFac')->nullable();
            $table->dateTime('fc_fechaEmi')->nullable();
            $table->string('fc_estDocFis')->nullable();
            $table->string('fc_docRecepSin')->nullable();
            $table->string('fc_codIntegracion')->nullable();
            $table->string('fc_urlSin')->nullable();
            $table->string('fc_idCliente')->nullable();
            $table->string('fc_idTurnos')->nullable();
            $table->longText('fc_data')->nullable();
            $table->longText('fc_data')->nullable();
            $table->string('fc_tipo',5)->nullable();

            $table->boolean('ca_est')->nullable();
            $table->integer('ca_idUsu')->nullable();
            $table->string('ca_tipo', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturacions');
    }
};
