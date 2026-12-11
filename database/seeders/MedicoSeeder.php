<?php

namespace Database\Seeders;

use App\Models\Medico;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MedicoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make(DatosDemo::PASSWORD);

        for ($i = 0; $i < 10; $i++) {
            Medico::create([
                'nombre' => DatosDemo::NOMBRES[$i],
                'apellido_paterno' => DatosDemo::APELLIDOS_PATERNOS[$i],
                'apellido_materno' => DatosDemo::APELLIDOS_MATERNOS[$i],
                'sexo' => DatosDemo::SEXOS[$i],
                'edad' => 30 + $i * 3,
                'telefono' => DatosDemo::telefono($i),
                'email' => 'medico'.($i + 1).'@health.com',
                'password' => $password,
                'calle' => DatosDemo::CALLES[$i],
                'numero_exterior' => (string) (100 + $i * 15),
                'numero_interior' => $i % 2 === 0 ? 'S/N' : 'Int. '.($i + 1),
                'id_municipio' => $i + 1,
                'colonia' => DatosDemo::COLONIAS[$i],
                'id_especialidad' => $i + 1,
                'hora_entrada' => $i < 5 ? '08:00:00' : '14:00:00',
                'hora_salida' => $i < 5 ? '14:00:00' : '20:00:00',
                'foto'=>'sinfoto.jpg'
            ]);
        }
    }
}
