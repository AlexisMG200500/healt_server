<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            User::factory()->create([
                'name' => "Usuario {$i}",
                'email' => "user{$i}@health.com",
                'password' => DatosDemo::PASSWORD,
            ]);
        }

        // El orden importa por las llaves foráneas
        $this->call([
            MunicipioSeeder::class,
            EspecialidadSeeder::class,
            StatusSeeder::class,
            UsuarioSeeder::class,
            MedicoSeeder::class,
            MedicoActualSeeder::class,
            MedicoLoginSeeder::class,
            PacienteSeeder::class,
            ConsultaSeeder::class,
            CuponSeeder::class,
            RecetaSeeder::class,
            EventoSeeder::class,
            PruebaSeeder::class,
        ]);
    }
}
