<?php

namespace Database\Seeders;

use App\Models\Paciente;
use Illuminate\Database\Seeder;

class PacienteSeeder extends Seeder
{
    public function run(): void
    {
        $nombres = ['Pedro', 'Lucía', 'Andrés', 'Valeria', 'Jorge', 'Camila', 'Ricardo', 'Daniela', 'Roberto', 'Paola'];
        $tiposSangre = ['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'A+'];

        for ($i = 0; $i < 10; $i++) {
            Paciente::create([
                'nombre' => $nombres[$i],
                'apellido_paterno' => DatosDemo::APELLIDOS_MATERNOS[$i],
                'apellido_materno' => DatosDemo::APELLIDOS_PATERNOS[$i],
                'sexo' => DatosDemo::SEXOS[$i],
                'edad' => (string) (8 + $i * 7),
                'tipo_sangre' => $tiposSangre[$i],
                'telefono' => '55'.str_pad((string) (20000000 + $i * 1234567), 8, '0', STR_PAD_LEFT),
                'email' => 'paciente'.($i + 1).'@health.com',
            ]);
        }
    }
}
