<?php

namespace Database\Seeders;

use App\Models\Cupon;
use Illuminate\Database\Seeder;

class CuponSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $porcentaje = 5 + $i * 5;

            Cupon::create([
                'id_paciente' => $i + 1,
                'cupon' => 'SALUD'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'porcentaje' => (string) $porcentaje,
                'fecha' => now(),
                'fecha_vencimiento' => now()->addMonths($i + 1),
                'descripcion' => "Descuento del {$porcentaje}% en consulta",
            ]);
        }
    }
}
