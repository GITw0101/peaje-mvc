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
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('em_codigo')->unique();
            $table->string('em_nombre');
            $table->string('em_direccion')->nullable();
            $table->string('em_telefono')->nullable();
            $table->string('em_repLegal')->nullable();
            $table->string('em_ruc')->nullable();
            $table->string('em_email')->nullable();
            $table->string('em_nit')->nullable();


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
        Schema::dropIfExists('empresas');
    }
};
