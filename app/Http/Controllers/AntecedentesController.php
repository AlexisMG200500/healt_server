<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antecedente;
use App\Models\Usuario;
use Session;

// Historial clinico del paciente (fase 9)
class AntecedentesController extends Controller
{
    // Lista los antecedentes de un paciente (activos y desactivados)
    public function antecedentes($id_paciente)
    {
        // Roles: solo el administrador o el medico o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','medico','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Solo sus datos: el paciente solo ve su propio historial
        if(session('sessiontipo') == 'paciente' and $id_paciente != session('sessionidusuario')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('principal');
        }
        $paciente = Usuario::withTrashed()->find($id_paciente);

        $consulta = Antecedente::withTrashed()
            ->join('usuarios', 'usuarios.id', '=', 'antecedentes.id_paciente')
            ->select('antecedentes.id', 'antecedentes.tipo', 'antecedentes.descripcion', 'antecedentes.created_at', 'antecedentes.deleted_at')
            ->where('antecedentes.id_paciente', $id_paciente)
            ->orderBy('antecedentes.tipo')
            ->get();

        return view('antecedentes.reporte_antecedentes')
            ->with('consulta', $consulta)
            ->with('paciente', $paciente);
    }

    // Muestra el formulario de alta
    public function alta_antecedente($id_paciente)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $paciente = Usuario::withTrashed()->find($id_paciente);

        return view('antecedentes.alta_antecedente')
            ->with('paciente', $paciente);
    }

    // Guarda un antecedente nuevo
    public function guardar_antecedente(Request $request)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id_paciente' => 'required|numeric',
            'tipo' => 'required|in:alergia,enfermedad crónica,cirugía,medicamento actual,otro',
            'descripcion' => 'required|max:255',
        ]);

        $antecedente = new Antecedente;
        $antecedente->id_paciente = $request->id_paciente;
        $antecedente->tipo = $request->tipo;
        $antecedente->descripcion = $request->descripcion;
        $antecedente->save();

        Session::flash('mensaje', "El antecedente ha sido dado de alta correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $request->id_paciente]);
    }

    public function desactivar_antecedente($id)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $antecedente = Antecedente::find($id);
        $antecedente->delete();

        Session::flash('mensaje', "El antecedente ha sido desactivado correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $antecedente->id_paciente]);
    }

    public function activar_antecedente($id)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        Antecedente::withTrashed()->where('id', $id)->restore();
        $antecedente = Antecedente::find($id);

        Session::flash('mensaje', "El antecedente ha sido activado correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $antecedente->id_paciente]);
    }

    public function borrar_antecedente($id)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $antecedente = Antecedente::withTrashed()->find($id);
        $id_paciente = $antecedente->id_paciente;
        $antecedente->forceDelete();

        Session::flash('mensaje2', "El antecedente ha sido borrado del sistema correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $id_paciente]);
    }

    public function modificar_antecedente($id)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Antecedente::withTrashed()->select('antecedentes.id', 'antecedentes.id_paciente', 'antecedentes.tipo', 'antecedentes.descripcion')
            ->where('id', $id)
            ->get();
        $paciente = Usuario::withTrashed()->find($consulta[0]->id_paciente);

        return view('antecedentes.modificar_antecedente')
            ->with('consulta', $consulta[0])
            ->with('paciente', $paciente);
    }

    public function guardar_cambios_antecedente(Request $request)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id' => 'required|numeric',
            'tipo' => 'required|in:alergia,enfermedad crónica,cirugía,medicamento actual,otro',
            'descripcion' => 'required|max:255',
        ]);

        $antecedente = Antecedente::withTrashed()->find($request->id);
        $antecedente->tipo = $request->tipo;
        $antecedente->descripcion = $request->descripcion;
        $antecedente->save();

        Session::flash('mensaje', "El antecedente ha sido modificado correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $antecedente->id_paciente]);
    }
}
