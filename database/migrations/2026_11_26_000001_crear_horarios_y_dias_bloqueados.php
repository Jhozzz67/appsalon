<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('dia_semana')->unique(); // 0 = domingo ... 6 = sábado
            $table->boolean('abierto')->default(true);
            $table->time('apertura')->default('09:00');
            $table->time('cierre')->default('18:00');
            $table->time('pausa_inicio')->nullable();
            $table->time('pausa_fin')->nullable();
            $table->timestamps();
        });

        Schema::create('dias_bloqueados', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique();
            $table->string('motivo', 120)->nullable();
            $table->timestamps();
        });

        // Horario inicial: lunes a sábado 09:00-18:00 con pausa 13:00-14:00; domingo cerrado
        for ($dia = 0; $dia <= 6; $dia++) {
            DB::table('horarios')->insert([
                'dia_semana'   => $dia,
                'abierto'      => $dia !== 0,
                'apertura'     => '09:00',
                'cierre'       => '18:00',
                'pausa_inicio' => '13:00',
                'pausa_fin'    => '14:00',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dias_bloqueados');
        Schema::dropIfExists('horarios');
    }
};