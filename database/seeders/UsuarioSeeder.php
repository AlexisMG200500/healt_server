<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make(DatosDemo::PASSWORD);

        for ($i = 0; $i < 10; $i++) {
            Usuario::create([
                'nombre' => DatosDemo::NOMBRES[$i],
                'apellidos' => DatosDemo::APELLIDOS_PATERNOS[$i].' '.DatosDemo::APELLIDOS_MATERNOS[$i],
                'email' => 'usuario'.($i + 1).'@health.com',
                'password' => $password,
                'id_municipio' => $i + 1,
            ]);
        }
    }
}
