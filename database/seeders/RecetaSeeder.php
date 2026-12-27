<?php

namespace Database\Seeders;

use App\Models\Receta;
use App\Models\RecetaDetalle;
use App\Models\Consulta;
use App\Models\Medico;
use App\Models\Medicamento;
use Illuminate\Database\Seeder;

class RecetaSeeder extends Seeder
{
    public function run(): void
    {
        // Una receta por cada consulta completada (id_status = 4), con 1 o 2 medicamentos
        $consultas = Consulta::where('id_status', 4)->get();

        foreach ($consultas as $n => $consulta) {
            $costoConsulta = Medico::find($consulta->id_medico)->precio_consulta;
            $adicional = $n * 20;

            $receta = Receta::create([
                'id_consulta' => $consulta->id,
                'fecha' => $consulta->fecha,
                'indicaciones' => 'Tomar con alimentos y regresar a revisión al terminar el tratamiento',
                'costo_consulta' => $costoConsulta,
                'costo_adicional' => $adicional,
                'total' => 0,
            ]);

            $totalMedicamentos = 0;
            foreach ([$n + 1, $n + 6] as $k => $idMedicamento) {
                if ($k === 1 && $n % 2 === 1) {
                    continue; // algunas recetas solo llevan 1 medicamento
                }
                $medicamento = Medicamento::find($idMedicamento);
                RecetaDetalle::create([
                    'id_receta' => $receta->id,
                    'id_medicamento' => $medicamento->id,
                    'cantidad' => 1,
                    'dosis' => '1 cada 8 horas',
                    'periodo' => '7 días',
                    'precio' => $medicamento->precio,
                ]);
                $totalMedicamentos += $medicamento->precio;
            }

            $receta->total = $costoConsulta + $adicional + $totalMedicamentos;
            $receta->save();
        }
    }
}
