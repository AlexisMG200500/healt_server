<?php

namespace Database\Seeders;

use App\Models\Medicamento;
use Illuminate\Database\Seeder;

class MedicamentoSeeder extends Seeder
{
    public function run(): void
    {
        $medicamentos = [
            ['Paracetamol 500 mg', 'Tableta', 45],
            ['Ambroxol 15 mg/5 ml', 'Jarabe', 85],
            ['Losartán 50 mg', 'Tableta', 120],
            ['Hidrocortisona 1%', 'Crema', 95],
            ['Ácido fólico 5 mg', 'Tableta', 60],
            ['Sumatriptán 50 mg', 'Tableta', 210],
            ['Lágrimas artificiales', 'Gotas', 130],
            ['Ibuprofeno 400 mg', 'Tableta', 55],
            ['Sertralina 50 mg', 'Tableta', 240],
            ['Omega 3 1000 mg', 'Cápsula', 180],
        ];

        foreach ($medicamentos as [$nombre, $presentacion, $precio]) {
            Medicamento::create([
                'nombre' => $nombre,
                'presentacion' => $presentacion,
                'precio' => $precio,
            ]);
        }
    }
}
