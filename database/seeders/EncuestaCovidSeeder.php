<?php

namespace Database\Seeders;

use App\Models\EncuestaCovid;
use App\Models\Respuesta;
use App\Models\Pregunta;
use Illuminate\Database\Seeder;

class EncuestaCovidSeeder extends Seeder
{
    public function run(): void
    {
        $preguntas = Pregunta::orderBy('orden')->get();

        // 3 encuestas de ejemplo: la primera con síntomas (no apto) y las otras sin síntomas (apto)
        foreach ([1, 2, 3] as $n => $idUsuario) {
            $encuesta = EncuestaCovid::create([
                'id_usuario' => $idUsuario,
                'fecha' => now()->subDays($n),
                'resultado' => $n === 0 ? 'no apto' : 'apto',
            ]);

            foreach ($preguntas as $p => $pregunta) {
                Respuesta::create([
                    'id_encuesta' => $encuesta->id,
                    'id_pregunta' => $pregunta->id,
                    'respuesta' => ($n === 0 && $p < 2), // el primero contestó "sí" en las 2 primeras
                ]);
            }
        }
    }
}
