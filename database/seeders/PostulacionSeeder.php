<?php

namespace Database\Seeders;

use App\Models\Asistencia;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostulacionSeeder extends Seeder
{
    public function run(): void
    {
        $voluntario = User::where('email', 'voluntario@voluntariado.test')->first();
        $convocatorias = Convocatoria::orderBy('fecha')->take(2)->get();

        if ($voluntario === null || $convocatorias->count() < 2) {
            return;
        }

        $aprobada = Postulacion::firstOrCreate(
            ['user_id' => $voluntario->id, 'convocatoria_id' => $convocatorias[0]->id],
            ['estado' => 'aprobada']
        );
        Asistencia::registrar($aprobada->id, true, 4);

        Postulacion::firstOrCreate(
            ['user_id' => $voluntario->id, 'convocatoria_id' => $convocatorias[1]->id],
            ['estado' => 'pendiente']
        );
    }
}
