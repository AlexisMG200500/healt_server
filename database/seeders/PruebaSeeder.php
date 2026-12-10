<?php

namespace Database\Seeders;

use App\Models\Prueba;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PruebaSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make(DatosDemo::PASSWORD);

        for ($i = 1; $i <= 10; $i++) {
            Prueba::create([
                'email' => "prueba{$i}@health.com",
                'password' => $password,
            ]);
        }
    }
}
