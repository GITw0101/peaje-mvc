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

            $table->integer('ss_idVehiculo');
            $table->date('ss_fechIn');
            $table->date('ss_fechFn');
            $table->integer('ss_cantDia')->nullable();
            $table->integer('ss_cantUsado')->nullable();
            $table->string('ss_detRespaldo')->nullable();
            $table->boolean('ss_vigencia')->nullable();
            $table->longText('ss_listVehiculos')->nullable();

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
