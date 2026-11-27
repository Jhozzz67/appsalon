<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Crea 8 servicios de ejemplo. Si ya existe uno con el mismo nombre, no lo modifica.
 */
class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['nombre' => 'Corte de Cabello Mujer',  'precio' => 35, 'duracion' => 60],
            ['nombre' => 'Corte de Cabello Hombre', 'precio' => 25, 'duracion' => 45],
            ['nombre' => 'Tinte Completo',          'precio' => 80, 'duracion' => 120],
            ['nombre' => 'Corte de Barba',          'precio' => 15, 'duracion' => 30],
            ['nombre' => 'Peinado Mujer',           'precio' => 30, 'duracion' => 45],
            ['nombre' => 'Peinado Hombre',          'precio' => 20, 'duracion' => 30],
            ['nombre' => 'Manicure',                'precio' => 20, 'duracion' => 45],
            ['nombre' => 'Tratamiento Capilar',     'precio' => 45, 'duracion' => 60],
        ];

        $tieneDuracion = Schema::hasColumn('servicios', 'duracion');

        foreach ($servicios as $datos) {
            $servicio = Servicio::firstOrNew(['nombre' => $datos['nombre']]);

            if ($servicio->exists) {
                continue;
            }

            if (! $tieneDuracion) {
                unset($datos['duracion']);
            }

            $servicio->forceFill($datos)->save();
        }
    }
}