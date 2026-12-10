<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $estatus = ['Pendiente', 'Confirmada', 'En curso', 'Completada', 'Cancelada', 'Reprogramada', 'No asistió', 'En espera', 'Pagada', 'Archivada'];

        foreach ($estatus as $status) {
            Status::create(['status' => $status]);
        }
    }
}
