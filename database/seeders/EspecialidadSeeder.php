<?php

namespace Database\Seeders;

use App\Models\Especialidad;
use Illuminate\Database\Seeder;

class EspecialidadSeeder extends Seeder
{
    public function run(): void
    {
        $especialidades = ['Medicina General', 'Pediatría', 'Cardiología', 'Dermatología', 'Ginecología', 'Neurología', 'Oftalmología', 'Traumatología', 'Psiquiatría', 'Nutriología'];

        foreach ($especialidades as $especialidad) {
            Especialidad::create(['especialidad' => $especialidad]);
        }
    }
}
