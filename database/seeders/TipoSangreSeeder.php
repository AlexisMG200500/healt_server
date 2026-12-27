<?php

namespace Database\Seeders;

use App\Models\TipoSangre;
use Illuminate\Database\Seeder;

class TipoSangreSeeder extends Seeder
{
    public function run(): void
    {
        // Los 8 tipos de sangre del proyecto viejo (mismo formato que usuarios.tipo_sangre)
        $tipos = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

        foreach ($tipos as $tipo) {
            TipoSangre::create(['tipo' => $tipo]);
        }
    }
}
