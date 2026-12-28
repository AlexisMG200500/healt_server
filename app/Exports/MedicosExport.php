<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Medico;
use App\Models\HorarioMedico;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MedicosExport implements FromView, ShouldAutoSize
{
    use Exportable;

    public function view(): View
    {
        $medicos = Medico::withTrashed()
        // leftJoin porque el municipio del medico puede venir vacio
        ->leftJoin('municipios','municipios.id','=','medicos.id_municipio')
        ->join('especialidades','especialidades.id','=','medicos.id_especialidad')
        // Nombre, telefono, email, etc. del medico estan en su cuenta de usuarios
        ->join('usuarios','usuarios.id','=','medicos.id_usuario')
        ->select('medicos.*','especialidades.especialidad','municipios.municipio',
          'usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno','usuarios.sexo',
          'usuarios.telefono','usuarios.email','usuarios.fecha_nacimiento')
        ->orderBy('usuarios.apellido_paterno')->orderBy('usuarios.nombre')->get();
        // Horarios por dia de cada medico (tabla horarios_medico)
        $horarios = HorarioMedico::orderBy('dia_semana')->orderBy('hora_inicio')->get()->groupBy('id_medico');

        return view('medicos.medicos_export')->with('medicos',$medicos)->with('horarios',$horarios);

    }
}
