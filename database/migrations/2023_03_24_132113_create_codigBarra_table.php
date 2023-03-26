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
        Schema::create('codigoBarra', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamps();

            $table->integer('cb_codigo');
            $table->integer('cb_idSusc')->nullable();
            $table->integer('cb_idVehiculo');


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
        Schema::dropIfExists('codigoBarra');
    }
};
