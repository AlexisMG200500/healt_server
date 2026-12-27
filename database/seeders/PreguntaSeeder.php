<?php

namespace Database\Seeders;

use App\Models\Pregunta;
use Illuminate\Database\Seeder;

class PreguntaSeeder extends Seeder
{
    public function run(): void
    {
        // Las 13 preguntas que tenía la encuesta COVID
        $preguntas = [
            '¿Siente fiebre, escalofríos como los de una gripe, o una fiebre con una temperatura tomada por la boca de 38,1°C (100,6°F) o más?',
            '¿Ha tenido una pérdida repentina del olfato sin congestión nasal (nariz tapada), con o sin pérdida del gusto?',
            '¿Ha desarrollado una tos o su tos crónica ha empeorado recientemente?',
            '¿Tiene problemas al respirar o le falta el aliento?',
            '¿Tiene dolor de garganta?',
            '¿Tiene secreción o congestión nasal de causa desconocida?',
            'Dolor de estómago',
            'Náuseas o vómitos',
            'Diarrea',
            'Fatiga inusualmente intensa sin razón obvia',
            'Pérdida significativa de apetito',
            'Dolores musculares generalizados inusuales o sin razón obvia (no relacionado con el esfuerzo físico)',
            'Dolor de cabeza inhabitual',
        ];

        foreach ($preguntas as $i => $pregunta) {
            Pregunta::create([
                'pregunta' => $pregunta,
                'orden' => $i + 1,
            ]);
        }
    }
}
