<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `citas_servicios`: une cada cita con los servicios elegidos.
 * Estructura pedida: citasServicios (id, citaId, servicioId)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas_servicios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('citaId')
                  ->constrained('citas')
                  ->cascadeOnDelete();

            // No se puede borrar un servicio que ya fue reservado
            $table->foreignId('servicioId')
                  ->constrained('servicios')
                  ->restrictOnDelete();

            $table->timestamps();

            $table->unique(['citaId', 'servicioId']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas_servicios');
    }
};