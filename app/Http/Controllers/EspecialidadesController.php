<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Especialidad;
use App\Models\Medico;
use Session;

class EspecialidadesController extends Controller
{
    // Lista todas las especialidades (activas y desactivadas) con cuantos medicos la usan
    public function reporte_especialidades()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Especialidad::withTrashed()->select('especialidades.id', 'especialidades.especialidad', 'especialidades.deleted_at')
            ->orderBy('especialidades.id')
            ->get();

        // Cuantos medicos tiene cada especialidad (tambien los desactivados)
        foreach ($consulta as $c) {
            $c->total_medicos = Medico::withTrashed()->where('id_especialidad', $c->id)->count();
        }

        return view('especialidades.reporte_especialidades')->with('consulta', $consulta);
    }

    // Muestra el formulario de alta con la siguiente clave
    public function alta_especialidad()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Especialidad::withTrashed()->orderBy('id', 'DESC')->take(1)->get();
        $cuantos = count($consulta);

        if ($cuantos == 0) {
            $idsigue = 1;
        } else {
            $idsigue = $consulta[0]->id + 1;
        }

        return view('especialidades.alta_especialidad')
            ->with('idsigue', $idsigue);
    }

    // Guarda una especialidad nueva
    public function guardar_especialidad(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // No se puede repetir (tambien revisa las desactivadas)
        $request->validate([
            'especialidad' => 'required|max:255|unique:especialidades,especialidad',
        ], [
            'especialidad.unique' => 'Esa especialidad ya existe (revisa tambien las desactivadas).',
        ]);

        $especialidad = new Especialidad;
        $especialidad->especialidad = $request->especialidad;
        $especialidad->save();

        Session::flash('mensaje', "La especialidad $request->especialidad ha sido dada de alta correctamente.");
        return redirect()->route('reporte_especialidades');
    }

    // Muestra el formulario para modificar una especialidad
    public function modificar_especialidad($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Especialidad::withTrashed()->select('especialidades.id', 'especialidades.especialidad')
            ->where('id', $id)
            ->get();

        return view('especialidades.modificar_especialidad')
            ->with('consulta', $consulta[0]);
    }

    // Guarda los cambios de una especialidad
    public function guardar_cambios_especialidad(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Puede guardar su mismo nombre, pero no el de otra especialidad
        $request->validate([
            'id' => 'required|numeric',
            'especialidad' => 'required|max:255|unique:especialidades,especialidad,' . $request->id,
        ], [
            'especialidad.unique' => 'Esa especialidad ya existe (revisa tambien las desactivadas).',
        ]);

        $especialidad = Especialidad::withTrashed()->find($request->id);
        $especialidad->especialidad = $request->especialidad;
        $especialidad->save();

        Session::flash('mensaje', "La especialidad $request->especialidad ha sido modificada correctamente.");
        return redirect()->route('reporte_especialidades');
    }

    public function desactivar_especialidad($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $especialidad = Especialidad::find($id);
        $especialidad->delete();

        Session::flash('mensaje', "La especialidad ha sido desactivada correctamente.");
        return redirect()->route('reporte_especialidades');
    }

    public function activar_especialidad($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        Especialidad::withTrashed()->where('id', $id)->restore();

        Session::flash('mensaje', "La especialidad ha sido activada correctamente.");
        return redirect()->route('reporte_especialidades');
    }

    // Solo se borra si ningun medico tiene esa especialidad
    public function borrar_especialidad($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $especialidad = Especialidad::withTrashed()->find($id);
        $cuantos = Medico::withTrashed()->where('id_especialidad', $id)->count();

        if ($cuantos == 0) {
            $especialidad->forceDelete();
            Session::flash('mensaje', "La especialidad ha sido borrada del sistema correctamente.");
            return redirect()->route('reporte_especialidades');
        } else {
            Session::flash('mensajeerror', 'No se puede borrar la especialidad porque tiene médicos registrados.');
            return redirect()->route('reporte_especialidades');
        }
    }
}
