<?php

namespace Database\Seeders;

use App\Models\Evento;
use Illuminate\Database\Seeder;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        $eventos = [
            ['Campaña de vacunación', 'Vacunación gratuita contra la influenza'],
            ['Jornada de salud visual', 'Revisión de la vista sin costo'],
            ['Plática de nutrición', 'Hábitos de alimentación saludable'],
            ['Donación de sangre', 'Colecta para el banco de sangre'],
            ['Feria de la salud', 'Módulos de toma de presión y glucosa'],
            ['Taller de primeros auxilios', 'Capacitación básica para la comunidad'],
            ['Día del corazón', 'Chequeo cardiológico gratuito'],
            ['Salud mental', 'Plática sobre manejo del estrés'],
            ['Detección de diabetes', 'Pruebas rápidas de glucosa'],
            ['Cuidado infantil', 'Revisión pediátrica y vacunas'],
        ];

        foreach ($eventos as $i => [$titulo, $descripcion]) {
            $inicio = now()->addWeeks($i + 1)->setTime(10, 0);

            Evento::create([
                'id_medico' => $i + 1,
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'fecha_inicio' => $inicio,
                'fecha_fin' => $inicio->copy()->addHours(3),
            ]);
        }
    }
}
