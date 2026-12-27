<?php

namespace Database\Seeders;

use App\Models\Antecedente;
use Illuminate\Database\Seeder;

class AntecedenteSeeder extends Seeder
{
    public function run(): void
    {
        $antecedentes = [
            [1, 'alergia', 'Penicilina'],
            [1, 'enfermedad crónica', 'Hipertensión'],
            [2, 'cirugía', 'Apendicectomía (2015)'],
            [3, 'alergia', 'Polen'],
            [4, 'medicamento actual', 'Losartán 50 mg diario'],
            [5, 'enfermedad crónica', 'Diabetes tipo 2'],
        ];

        foreach ($antecedentes as [$idPaciente, $tipo, $descripcion]) {
            Antecedente::create([
                'id_paciente' => $idPaciente,
                'tipo' => $tipo,
                'descripcion' => $descripcion,
            ]);
        }
    }
}
