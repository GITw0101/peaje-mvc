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

            $table->string('ms_Respaldo');
            $table->integer('ms_paseDia');
            $table->date('ms_fechaInicio');
            $table->date('ms_fechaFinal');
            $table->longText('ms_costo'); //['costoU'=>#,'costoT'=>#]
            $table->boolean('ms_estadoVigencia');

            $table->longText('ms_dataVehiculos');
            $table->integer('ms_idEmpresa')->nullable();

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
