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
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // nombre del medico desde su cuenta de usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        ->join('especialidades','medicos.id_especialidad','=','especialidades.id')
        ->join('status','consultas.id_status','=','status.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->select('consultas.*','especialidades.especialidad','um.nombre','um.apellido_paterno',
        'um.apellido_materno','status.status','usuarios.nombre as paciente_nombre',
        'usuarios.apellido_paterno as paciente_apellido_paterno','usuarios.apellido_materno as paciente_apellido_materno')
        ->get();

        return view('consultas.consultas_export')->with('consultas',$consultas);
    }
}
