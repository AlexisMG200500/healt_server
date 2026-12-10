<?php

namespace Database\Seeders;

use App\Models\Municipio;
use Illuminate\Database\Seeder;

class MunicipioSeeder extends Seeder
{
    public function run(): void
    {
        $municipios = ['Toluca', 'Metepec', 'Zinacantepec', 'Lerma', 'Tenancingo', 'Ixtapan de la Sal', 'Valle de Bravo', 'Atlacomulco', 'Tenango del Valle', 'San Mateo Atenco'];

        foreach ($municipios as $municipio) {
            Municipio::create(['municipio' => $municipio]);
        }
    }
}
