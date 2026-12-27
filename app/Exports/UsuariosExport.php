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
        // Los pacientes son la tabla usuarios
        $pacientes = Usuario::withTrashed()
        ->select('usuarios.id','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno','usuarios.sexo','usuarios.tipo_sangre',
        'usuarios.telefono','usuarios.email')->get();        
        
        return view('pacientes.pacientes_export')->with('pacientes',$pacientes);
    }
}
