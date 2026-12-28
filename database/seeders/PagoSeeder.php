<?php

namespace Database\Seeders;

use App\Models\Pago;
use App\Models\Receta;
use App\Models\Cupon;
use Illuminate\Database\Seeder;

class PagoSeeder extends Seeder
{
    public function run(): void
    {
        $metodos = ['efectivo', 'tarjeta', 'transferencia'];

        // Se pagan las 3 primeras recetas; la de la consulta 1 usó el cupón 1
        foreach (Receta::orderBy('id')->take(3)->get() as $n => $receta) {
            // El cupon 1 se usa en el pago de la primera receta
            $cupon = $n === 0 ? Cupon::find(1) : null;
            $descuento = $cupon ? round($receta->total * $cupon->porcentaje / 100, 2) : 0;

            Pago::create([
                'id_receta' => $receta->id,
                'id_cupon' => $cupon ? $cupon->id : null,
                'monto' => $receta->total,
                'descuento' => $descuento,
                'total' => $receta->total - $descuento,
                'metodo' => $metodos[$n],
                'fecha' => $receta->fecha,
            ]);
        }
    }
}
