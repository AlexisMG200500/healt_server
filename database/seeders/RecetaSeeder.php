<?php

namespace Database\Seeders;

use App\Models\Receta;
use Illuminate\Database\Seeder;

class RecetaSeeder extends Seeder
{
    public function run(): void
    {
        $medicamentos = [
            ['Tableta', 'Paracetamol 500 mg', 'Analgésico', '1 tableta cada 8 horas', '5 días'],
            ['Jarabe', 'Ambroxol 15 mg/5 ml', 'Mucolítico', '5 ml cada 8 horas', '7 días'],
            ['Tableta', 'Losartán 50 mg', 'Antihipertensivo', '1 tableta cada 24 horas', '30 días'],
            ['Crema', 'Hidrocortisona 1%', 'Corticoide tópico', 'Aplicar 2 veces al día', '10 días'],
            ['Tableta', 'Ácido fólico 5 mg', 'Suplemento', '1 tableta cada 24 horas', '90 días'],
            ['Tableta', 'Sumatriptán 50 mg', 'Antimigrañoso', '1 tableta al iniciar el dolor', '15 días'],
            ['Gotas', 'Lágrimas artificiales', 'Lubricante ocular', '1 gota cada 6 horas', '30 días'],
            ['Tableta', 'Ibuprofeno 400 mg', 'Antiinflamatorio', '1 tableta cada 8 horas', '7 días'],
            ['Tableta', 'Sertralina 50 mg', 'Antidepresivo', '1 tableta cada 24 horas', '60 días'],
            ['Cápsula', 'Omega 3 1000 mg', 'Suplemento', '1 cápsula cada 24 horas', '30 días'],
        ];

        foreach ($medicamentos as $i => [$tipo, $medicamento, $informacion, $dosis, $periodo]) {
            $consulta = 400 + $i * 50;
            $adicional = $i * 20;
            $precioMed = 80 + $i * 25;

            Receta::create([
                'fecha' => now()->subDays($i),
                'id_paciente' => $i + 1,
                'id_medico' => $i + 1,
                'tipo_medicamento' => $tipo,
                'medicamento' => $medicamento,
                'informacion' => $informacion,
                'dosis' => $dosis,
                'periodo' => $periodo,
                'observacion' => 'Tomar con alimentos y regresar a revisión al terminar el tratamiento',
                'preciocon' => (string) $consulta,
                'costoadicional' => (string) $adicional,
                'preciomed' => (string) $precioMed,
                'totalpagar' => (string) ($consulta + $adicional + $precioMed),
            ]);
        }
    }
}
