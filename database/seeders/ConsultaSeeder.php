<?php

namespace Database\Seeders;

use App\Models\Consulta;
use Illuminate\Database\Seeder;

class ConsultaSeeder extends Seeder
{
    public function run(): void
    {
        $motivos = ['Revisión general', 'Control de peso', 'Dolor de pecho leve', 'Erupción en brazos', 'Control prenatal', 'Migraña recurrente', 'Revisión de la vista', 'Dolor de tobillo', 'Ansiedad', 'Plan de alimentación'];
        $diagnosticos = ['Sano', 'Sobrepeso leve', 'Se solicitan estudios', 'Dermatitis', 'Embarazo normal', 'Migraña', 'Miopía leve', 'Esguince grado 1', 'Ansiedad leve', 'Dieta balanceada'];

        for ($i = 0; $i < 10; $i++) {
            // Las 5 primeras ya pasaron (Completada), las otras son a futuro (Pendiente / Confirmada)
            $pasada = $i < 5;

            Consulta::create([
                'id_paciente' => $i + 1,
                'id_medico' => $i + 1,
                'id_status' => $pasada ? 4 : ($i % 2 === 0 ? 1 : 2),
                'fecha' => $pasada ? now()->subDays(5 - $i)->setTime(9 + $i, 0) : now()->addDays($i)->setTime(9 + $i % 5, 0),
                'motivo' => $motivos[$i],
                'peso' => $pasada ? 55 + $i * 3 : null,
                'talla' => $pasada ? 1.55 + $i * 0.03 : null,
                'temperatura' => $pasada ? 36.5 : null,
                'presion' => $pasada ? '120/80' : null,
                'diagnostico' => $pasada ? $diagnosticos[$i] : null,
                'observaciones' => $pasada ? 'Regresar a revisión en un mes' : null,
            ]);
        }
    }
}
