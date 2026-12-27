<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make(DatosDemo::PASSWORD);

        // id de tipos_sangre (orden de TipoSangreSeeder: 1=A+ 2=A- 3=B+ 4=B- 5=AB+ 6=AB- 7=O+ 8=O-)
        $tiposSangre = [7, 8, 1, 2, 3, 4, 5, 6, 7, 1];

        for ($i = 0; $i < 10; $i++) {
            $fechaNacimiento = now()->subYears(20 + $i * 4)->subDays($i * 15);

            Usuario::create([
                'nombre' => DatosDemo::NOMBRES[$i],
                'apellido_paterno' => DatosDemo::APELLIDOS_PATERNOS[$i],
                'apellido_materno' => DatosDemo::APELLIDOS_MATERNOS[$i],
                'sexo' => DatosDemo::SEXOS[$i],
                'fecha_nacimiento' => $fechaNacimiento->toDateString(),
                'telefono' => '55'.str_pad((string) (30000000 + $i * 1234567), 8, '0', STR_PAD_LEFT),
                'id_tipo_sangre' => $tiposSangre[$i],
                'email' => 'usuario'.($i + 1).'@health.com',
                'password' => $password,
                'tipo_usuario' => 'paciente',
                'id_municipio' => $i + 1,
            ]);
        }

        // Usuario administrador
        Usuario::create([
            'nombre' => 'Administrador',
            'apellido_paterno' => 'General',
            'apellido_materno' => 'Sistema',
            'sexo' => 'M',
            'fecha_nacimiento' => '1990-01-01',
            'telefono' => '5500000000',
            'id_tipo_sangre' => 7,
            'email' => 'admin@health.com',
            'password' => $password,
            'tipo_usuario' => 'administrador',
            'id_municipio' => 1,
        ]);
    }
}
