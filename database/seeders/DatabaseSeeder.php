<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Admin Portal',     'email' => 'admin@voluntariado.test',       'rol' => 'administrador'],
            ['name' => 'Coordinador Demo', 'email' => 'coordinador@voluntariado.test', 'rol' => 'coordinador'],
            ['name' => 'Voluntario Demo',  'email' => 'voluntario@voluntariado.test',  'rol' => 'voluntario'],
        ];

        foreach ($usuarios as $u) {
            $user = User::firstOrNew(['email' => $u['email']]);
            $user->forceFill([
                'name' => $u['name'],
                'rol' => $u['rol'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ])->save();
        }
        $this->call(ConvocatoriaSeeder::class);
        $this->call(PostulacionSeeder::class);
        $this->call(PerfilOngSeeder::class);
    }
}
