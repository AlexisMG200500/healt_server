<?php

namespace App\Exports;

use App\Models\Receta;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RecetasExport implements FromView, ShouldAutoSize
{
    use Exportable;

    public function view(): View
    {
        $recetas = Receta::join('pacientes','recetas.id_paciente','=','pacientes.id')
        ->join('medicos','recetas.id_medico','=','medicos.id')
        ->select('recetas.*','pacientes.nombre as paciente','pacientes.apellido_paterno as paciente_paterno',
        'medicos.nombre as medico','medicos.apellido_paterno as medico_paterno')
        ->get();

        return view('recetas.exportrecetas')->with('recetas',$recetas);
    }
}
