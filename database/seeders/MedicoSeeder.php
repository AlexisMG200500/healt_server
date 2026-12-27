<?php

namespace Database\Seeders;

use App\Models\Medico;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class MedicoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make(DatosDemo::PASSWORD);

        // Coordenadas aproximadas de cada municipio (mismo orden que MunicipioSeeder)
        $coordenadas = [
            [19.2826440, -99.6556650], // Toluca
            [19.2513000, -99.6047000], // Metepec
            [19.2833000, -99.7333000], // Zinacantepec
            [19.2847000, -99.5110000], // Lerma
            [18.9608000, -99.5906000], // Tenancingo
            [18.8436000, -99.6797000], // Ixtapan de la Sal
            [19.1925000, -100.1310000], // Valle de Bravo
            [19.7989000, -99.8764000], // Atlacomulco
            [19.1050000, -99.5900000], // Tenango del Valle
            [19.2667000, -99.5333000], // San Mateo Atenco
        ];

        for ($i = 0; $i < 10; $i++) {
            // Primero la cuenta del médico (con ella inicia sesión)
            $usuario = Usuario::create([
                'nombre' => DatosDemo::NOMBRES[$i],
                'apellido_paterno' => DatosDemo::APELLIDOS_PATERNOS[$i],
                'apellido_materno' => DatosDemo::APELLIDOS_MATERNOS[$i],
                'sexo' => DatosDemo::SEXOS[$i],
                'telefono' => DatosDemo::telefono($i),
                'email' => 'medico'.($i + 1).'@health.com',
                'password' => $password,
                'tipo_usuario' => 'medico',
                'id_municipio' => $i + 1,
            ]);

            Medico::create([
                'id_usuario' => $usuario->id,
                'nombre' => DatosDemo::NOMBRES[$i],
                'apellido_paterno' => DatosDemo::APELLIDOS_PATERNOS[$i],
                'apellido_materno' => DatosDemo::APELLIDOS_MATERNOS[$i],
                'sexo' => DatosDemo::SEXOS[$i],
                'edad' => 30 + $i * 3,
                'telefono' => DatosDemo::telefono($i),
                'email' => 'medico'.($i + 1).'@health.com',
                'calle' => DatosDemo::CALLES[$i],
                'numero_exterior' => (string) (100 + $i * 15),
                'numero_interior' => $i % 2 === 0 ? 'S/N' : 'Int. '.($i + 1),
                'id_municipio' => $i + 1,
                'colonia' => DatosDemo::COLONIAS[$i],
                'id_especialidad' => $i + 1,
                'cedula' => (string) (10234560 + $i),
                'hora_entrada' => $i < 5 ? '08:00:00' : '14:00:00',
                'hora_salida' => $i < 5 ? '14:00:00' : '20:00:00',
                'precio_consulta' => 400 + $i * 50,
                'latitud' => $coordenadas[$i][0],
                'longitud' => $coordenadas[$i][1],
                'foto' => 'sinfoto.jpg',
            ]);
        }
    }
}
