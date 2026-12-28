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
                'codigo' => 'SALUD'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'porcentaje' => $porcentaje,
                'descripcion' => "Descuento del {$porcentaje}% en consulta",
                'fecha_vencimiento' => now()->addMonths($i + 1)->toDateString(),
                'id_usuario' => $i + 1,
            ]);
        }
    }
}
