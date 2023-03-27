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
        Schema::create('suscripcions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('ss_Respaldo');
            $table->integer('ss_paseDia');
            $table->date('ss_fechaInicio');
            $table->date('ss_fechaFinal');
            $table->longText('ss_costo'); //['costoU'=>#,'costoT'=>#]
            $table->boolean('ss_estadoVigencia');

            $table->longText('ss_dataVehiculos');
            $table->integer('ss_idEmpresa')->nullable();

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
        Schema::dropIfExists('suscripcions');
    }
};
