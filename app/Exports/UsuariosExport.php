<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use App\Models\Usuario;
use App\Models\Municipio;

class UsuariosExport implements ShouldAutoSize, FromView
{
    public function view(): View{
        // Los pacientes son la tabla usuarios
        // El tipo de sangre sale de la tabla tipos_sangre
        $pacientes = Usuario::withTrashed()
        ->where('usuarios.tipo_usuario','=','paciente') // solo pacientes
        ->leftJoin('tipos_sangre','tipos_sangre.id','=','usuarios.id_tipo_sangre')
        ->select('usuarios.id','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno','usuarios.sexo','tipos_sangre.tipo as tipo_sangre',
        'usuarios.telefono','usuarios.email')->get();        
        
        return view('pacientes.pacientes_export')->with('pacientes',$pacientes);
    }
}
