<?php

namespace Database\Seeders;

use App\Models\Convocatoria;
use Illuminate\Database\Seeder;

class ConvocatoriaSeeder extends Seeder
{
    public function run(): void
    {
        $convocatorias = [
            ['actividad' => 'Limpieza de Parque', 'ong' => 'Huanuco Verde', 'fecha' => '2026-11-15', 'ubicacion' => 'Huanuco', 'cupos' => 30],
            ['actividad' => 'Campana Medica', 'ong' => 'Manos Unidas', 'fecha' => '2026-11-22', 'ubicacion' => 'Tingo Maria', 'cupos' => 15],
            ['actividad' => 'Apoyo Escolar', 'ong' => 'Educa Peru', 'fecha' => '2026-11-29', 'ubicacion' => 'Amarilis', 'cupos' => 20],
            ['actividad' => 'Reforestacion', 'ong' => 'Huanuco Verde', 'fecha' => '2026-12-06', 'ubicacion' => 'Pillco Marca', 'cupos' => 40],
            ['actividad' => 'Entrega de Abrigo', 'ong' => 'Corazones Solidarios', 'fecha' => '2026-12-13', 'ubicacion' => 'Cayhuayna', 'cupos' => 25],
        ];

        foreach ($convocatorias as $c) {
            Convocatoria::updateOrCreate(
                ['actividad' => $c['actividad']],
                $c + ['descripcion' => 'Actividad de voluntariado organizada por '.$c['ong'].'.']
            );
        }
    }
}
