<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Usuario {$i}",
                'email' => "user{$i}@health.com",
                'email_verified_at' => now(),
                'password' => DatosDemo::PASSWORD,
                'remember_token' => Str::random(10),
            ]);
        }

        // El orden importa por las llaves foráneas
        $this->call([
            MunicipioSeeder::class,
            EspecialidadSeeder::class,
            StatusSeeder::class,
            TipoSangreSeeder::class,
            MedicamentoSeeder::class,
            UsuarioSeeder::class,
            AntecedenteSeeder::class,
            MedicoSeeder::class,
            HorarioMedicoSeeder::class,
            ConsultaSeeder::class,
            CuponSeeder::class,
            RecetaSeeder::class,
            PagoSeeder::class,
            EventoSeeder::class,
            PreguntaSeeder::class,
            EncuestaCovidSeeder::class,
        ]);
    }
}