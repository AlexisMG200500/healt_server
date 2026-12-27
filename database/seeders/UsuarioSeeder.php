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

        $tiposSangre = ['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'A+'];

        for ($i = 0; $i < 10; $i++) {
            $fechaNacimiento = now()->subYears(20 + $i * 4)->subDays($i * 15);

            Usuario::create([
                'nombre' => DatosDemo::NOMBRES[$i],
                'apellido_paterno' => DatosDemo::APELLIDOS_PATERNOS[$i],
                'apellido_materno' => DatosDemo::APELLIDOS_MATERNOS[$i],
                'sexo' => DatosDemo::SEXOS[$i],
                'fecha_nacimiento' => $fechaNacimiento->toDateString(),
                'edad' => $fechaNacimiento->age,
                'telefono' => '55'.str_pad((string) (30000000 + $i * 1234567), 8, '0', STR_PAD_LEFT),
                'tipo_sangre' => $tiposSangre[$i],
                'email' => 'usuario'.($i + 1).'@health.com',
                'password' => $password,
                'tipo_usuario' => 'administrador',
                'id_municipio' => $i + 1,
            ]);
        }
    }
}
