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
        Schema::create('codvehis', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->integer('cv_idVehiculo')->nullable();
            $table->integer('cv_idSuscripcion')->nullable();
            $table->integer('cv_codigo')->nullable();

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
        Schema::dropIfExists('codvehis');
    }
};
