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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->integer("vh_Codigo")->nullable();
            $table->string("vh_Empresa")->nullable();
            $table->string("vh_Placa")->nullable();
            $table->string("vh_Color")->nullable();
            $table->string("vh_Tipo")->nullable();
            $table->string("vh_Marca")->nullable();
            $table->string("vh_Modelo")->nullable();
            $table->dateTime("vh_IniPermiso")->nullable();
            $table->dateTime("vh_FinPermiso")->nullable();
            $table->string("vh_Propietario")->nullable();
            $table->string("vh_TipoActiv")->nullable();
            $table->string("vh_Estado")->nullable();
            $table->string("vh_CodBarras")->nullable();
            $table->datetime("vh_FechaUltImp")->nullable();
            $table->dateTime("vh_FechaAnul")->nullable();
            $table->string("vh_OperAnul")->nullable();
            $table->string("vh_MP")->nullable();
            $table->longText('vh_data')->nullable();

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
        Schema::dropIfExists('vehiculos');
    }
};
