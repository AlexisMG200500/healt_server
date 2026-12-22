<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use App\Models\Usuario;
use App\Models\Municipio;
use App\Models\Paciente;

class UsuariosExport implements ShouldAutoSize, FromView
{
    public function view(): View{
        $pacientes = Paciente::withTrashed()
        ->select('pacientes.id','pacientes.nombre','pacientes.apellido_paterno','pacientes.apellido_materno','pacientes.sexo','pacientes.tipo_sangre',
        'pacientes.telefono','pacientes.email')->get();        
        
        return view('pacientes.pacientes_export')->with('pacientes',$pacientes);
    }
}
