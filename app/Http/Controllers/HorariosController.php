<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HorarioMedico;
use App\Models\Medico;
use Session;

class HorariosController extends Controller
{
    // Lista de médicos para elegir de quién ver los horarios
    public function reporte_horarios()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // el nombre del medico viene de su cuenta en usuarios
        $medicos = Medico::join('especialidades', 'especialidades.id', '=', 'medicos.id_especialidad')
            ->join('usuarios', 'medicos.id_usuario', '=', 'usuarios.id')
            ->select('medicos.*', 'especialidades.especialidad', 'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno')
            ->orderBy('medicos.id')
            ->get();

        return view('horarios.reporte_horarios')->with('medicos', $medicos);
    }

    // Lista los horarios de un médico
    public function horarios($id)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // el medico solo ve y cambia sus propios horarios
        if(session('sessiontipo') == 'medico' and $id != session('sessionidmedico')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('perfil');
        }
        // nombre del medico desde su cuenta en usuarios
        $medico = Medico::join('usuarios', 'medicos.id_usuario', '=', 'usuarios.id')
            ->select('medicos.*', 'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno')
            ->where('medicos.id', $id)->get();

        $consulta = HorarioMedico::where('id_medico', $id)
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        // nombres de los días (1 = lunes ... 7 = domingo)
        $dias = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];

        return view('horarios.horarios')
            ->with('medico', $medico[0])
            ->with('consulta', $consulta)
            ->with('dias', $dias);
    }

    // Muestra el formulario de alta de horario para un médico
    public function alta_horario($id)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // el medico solo ve y cambia sus propios horarios
        if(session('sessiontipo') == 'medico' and $id != session('sessionidmedico')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('perfil');
        }
        // nombre del medico desde su cuenta en usuarios
        $medico = Medico::join('usuarios', 'medicos.id_usuario', '=', 'usuarios.id')
            ->select('medicos.*', 'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno')
            ->where('medicos.id', $id)->get();
        $dias = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];

        return view('horarios.alta_horario')
            ->with('medico', $medico[0])
            ->with('dias', $dias);
    }

    // Guarda un horario nuevo
    public function guardar_horario(Request $request)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id_medico' => 'required|numeric',
            'dia_semana' => 'required|integer|between:1,7',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
        ]);

        // el medico solo ve y cambia sus propios horarios
        if(session('sessiontipo') == 'medico' and $request->id_medico != session('sessionidmedico')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('perfil');
        }
        $horario = new HorarioMedico;
        $horario->id_medico = $request->id_medico;
        $horario->dia_semana = $request->dia_semana;
        $horario->hora_inicio = $request->hora_inicio;
        $horario->hora_fin = $request->hora_fin;
        $horario->save();

        Session::flash('mensaje', "El horario ha sido dado de alta correctamente.");
        return redirect()->route('horarios', ['id' => $request->id_medico]);
    }

    // Borra un horario
    public function borrar_horario($id)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $horario = HorarioMedico::withTrashed()->find($id);
        $id_medico = $horario->id_medico;
        // el medico solo ve y cambia sus propios horarios
        if(session('sessiontipo') == 'medico' and $id_medico != session('sessionidmedico')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('perfil');
        }
        $horario->forceDelete();

        Session::flash('mensaje', "El horario ha sido borrado correctamente.");
        return redirect()->route('horarios', ['id' => $id_medico]);
    }
}
