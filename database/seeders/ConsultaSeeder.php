<?php

namespace Database\Seeders;

use App\Models\Consulta;
use Illuminate\Database\Seeder;

class ConsultaSeeder extends Seeder
{
    public function run(): void
    {
        $observaciones = ['Revisión general sin complicaciones', 'Control de peso y talla', 'Dolor de pecho leve, se solicitan estudios', 'Erupción cutánea en brazos', 'Control prenatal', 'Migraña recurrente', 'Revisión de agudeza visual', 'Esguince de tobillo', 'Seguimiento de ansiedad', 'Plan de alimentación'];

        for ($i = 0; $i < 10; $i++) {
            Consulta::create([
                'id_medico' => $i + 1,
                'id_especialidad' => $i + 1,
                'fecha' => now()->addDays($i)->setTime(9 + $i % 8, 0),
                'peso' => (string) (55 + $i * 3).' kg',
                'observaciones' => $observaciones[$i],
                'id_status' => $i + 1,
            ]);
        }
    }
}
