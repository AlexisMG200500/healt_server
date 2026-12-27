<?php

namespace Database\Seeders;

use App\Models\HorarioMedico;
use Illuminate\Database\Seeder;

class HorarioMedicoSeeder extends Seeder
{
    public function run(): void
    {
        // Cada médico atiende de lunes a viernes; los 5 primeros en la mañana y los otros en la tarde
        for ($medico = 1; $medico <= 10; $medico++) {
            for ($dia = 1; $dia <= 5; $dia++) {
                HorarioMedico::create([
                    'id_medico' => $medico,
                    'dia_semana' => $dia,
                    'hora_inicio' => $medico <= 5 ? '08:00:00' : '14:00:00',
                    'hora_fin' => $medico <= 5 ? '14:00:00' : '20:00:00',
                ]);
            }
        }
    }
}
