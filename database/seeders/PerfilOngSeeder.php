<?php

namespace Database\Seeders;

use App\Models\PerfilOng;
use App\Models\User;
use Illuminate\Database\Seeder;

class PerfilOngSeeder extends Seeder
{
    public function run(): void
    {
        $coordinador = User::where('email', 'coordinador@voluntariado.test')->first();

        if ($coordinador === null) {
            return;
        }

        PerfilOng::guardarPara($coordinador->id, [
            'nombre' => 'Huanuco Verde',
            'descripcion' => 'ONG dedicada al cuidado del ambiente y la reforestacion en la region.',
            'contacto' => 'contacto@huanucoverde.test',
            'sitio_web' => 'https://huanucoverde.test',
        ]);
    }
}
