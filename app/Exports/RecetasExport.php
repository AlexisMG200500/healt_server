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
        // El paciente y el medico se sacan de la consulta de la receta
        $recetas = Receta::join('consultas','recetas.id_consulta','=','consultas.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->join('medicos','consultas.id_medico','=','medicos.id')
        ->select('recetas.*','usuarios.nombre as paciente','usuarios.apellido_paterno as paciente_paterno',
        'medicos.nombre as medico','medicos.apellido_paterno as medico_paterno')
        ->get();

        return view('recetas.recetas_export')->with('recetas',$recetas);
    }
}
