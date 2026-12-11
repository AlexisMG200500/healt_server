<?php

namespace Database\Seeders;

use App\Models\MedicoLogin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MedicoLoginSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make(DatosDemo::PASSWORD);
        $localidades = ['Toluca', 'Metepec', 'Zinacantepec', 'Lerma', 'Tenancingo', 'Ixtapan de la Sal', 'Valle de Bravo', 'Atlacomulco', 'Tenango del Valle', 'San Mateo Atenco'];

        for ($i = 0; $i < 10; $i++) {
            MedicoLogin::create([
                'nombre' => DatosDemo::NOMBRES[$i],
                'apellido_paterno' => DatosDemo::APELLIDOS_PATERNOS[$i],
                'apellido_materno' => DatosDemo::APELLIDOS_MATERNOS[$i],
                'localidad' => $localidades[$i],
                'telefono' => DatosDemo::telefono($i),
                'sexo' => DatosDemo::SEXOS[$i] === 'M' ? 'Masculino' : 'Femenino',
                'id_especialidad' => $i + 1,
                'cedula' => (string) (12345670 + $i),
                'horainicio' => $i < 5 ? '08:00' : '14:00',
                'horafin' => $i < 5 ? '14:00' : '20:00',
                'foto' => 'default.png',
                'email' => 'login'.($i + 1).'@health.com',
                'password' => $password,
            ]);
        }
    }
}
