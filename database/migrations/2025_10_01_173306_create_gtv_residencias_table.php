<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gtv_residencias', function (Blueprint $table) {
            $table->id();

            // DATOS DEL ASESOR
            $table->string('asesor_externo', 50)->nullable();
            $table->string('puesto_asesor_externo', 50)->nullable();
            $table->string('asesor_interno', 50)->nullable();
            $table->string('puesto_asesor_interno', 50)->nullable();

            // CONTACTO
            $table->string('correo', 100)->nullable();

            // SEGURO
            $table->boolean('seguro')->default(false);
            $table->string('no_seguro', 100)->nullable(); // ← NÚMERO / NOMBRE

            // COORDINADOR
            $table->string('coordinador', 50)->nullable();

            // ESTADOS
            $table->boolean('aceptado')->default(false);
            $table->boolean('impreso')->default(false);
            $table->boolean('acreditado')->default(false);
            $table->boolean('autoriza_asesor')->default(false);

            // REVISORES
            $table->string('revisor_1', 50)->nullable();
            $table->string('revisor_2', 50)->nullable();

            // INTERMEDIARIO
            $table->string('intermediario', 50)->nullable();
            $table->string('puesto_intermediario', 50)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gtv_residencias');
    }
};