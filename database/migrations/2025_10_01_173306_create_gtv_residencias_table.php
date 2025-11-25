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

            // Campos opcionales
            $table->string('asesor_externo', 50)->nullable();
            $table->string('puesto_asesor_externo', 50)->nullable();
            $table->string('asesor_interno', 50)->nullable();
            $table->string('puesto_asesor_interno', 50)->nullable();

            // Contacto
            $table->string('correo', 100)->nullable();

            // Campos obligatorios
            $table->integer('seguro');
            $table->string('no_seguro', 50);

            // Coordinador (AHORA REALMENTE NULLABLE)
            $table->string('coordinador', 50)->nullable();

            // Estados tipo char(1)
            $table->char('aceptado', 1)->nullable();
            $table->char('impreso', 1)->nullable();
            $table->char('acreditado', 1)->nullable();
            $table->char('autoriza_asesor', 1)->nullable();

            // Revisores
            $table->string('revisor_1', 50)->nullable();
            $table->string('revisor_2', 50)->nullable();

            // Intermediario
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