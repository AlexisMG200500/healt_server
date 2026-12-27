<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Consulta;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ConsultasExport implements FromView, ShouldAutoSize
{
    use Exportable;

    public function view(): View
    {
        $consultas = Consulta::withTrashed()
        ->join('especialidades','consultas.id_especialidad','=','especialidades.id')
        ->join('medicos','consultas.id_medico','=','medicos.id')
        ->join('status','consultas.id_status','=','status.id')
        ->select('consultas.*','especialidades.especialidad','medicos.nombre','medicos.apellido_paterno',
        'medicos.apellido_materno','status.status')
        ->get();

        return view('consultas.consultas_export')->with('consultas',$consultas);
    }
}
