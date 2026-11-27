<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['nombre' => 'Corte de Cabello Hombre', 'precio' => 50, 'duracion' => 45],
            ['nombre' => 'Corte de Cabello Mujer',  'precio' => 35, 'duracion' => 60],
            ['nombre' => 'Tinte Completo',          'precio' => 80, 'duracion' => 120],
            ['nombre' => 'Barba y Perfilado',       'precio' => 20, 'duracion' => 30],
            ['nombre' => 'Peinado',                 'precio' => 40, 'duracion' => 45],
            ['nombre' => 'Manicure',                'precio' => 25, 'duracion' => 40],
            ['nombre' => 'Tratamiento Capilar',     'precio' => 60, 'duracion' => 60],
            ['nombre' => 'Lavado y Secado',         'precio' => 15, 'duracion' => 30],
        ];

        foreach ($servicios as $servicio) {
            // Si ya existe un servicio con ese nombre, no lo toca ni lo duplica
            Servicio::firstOrCreate(
                ['nombre' => $servicio['nombre']],
                ['precio' => $servicio['precio'], 'duracion' => $servicio['duracion']]
            );
        }
    }
}