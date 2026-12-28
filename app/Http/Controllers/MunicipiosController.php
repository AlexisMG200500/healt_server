<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Municipio;
use App\Models\Medico;
use App\Models\Usuario;
use Session;

class MunicipiosController extends Controller
{
    // Lista todos los municipios (activos y desactivados)
    public function reporte_municipios()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Municipio::withTrashed()->select('municipios.id', 'municipios.municipio', 'municipios.deleted_at')
            ->orderBy('municipios.id')
            ->get();

        // Cuantos medicos y pacientes usan cada municipio
        foreach ($consulta as $c) {
            $c->total_medicos = Medico::withTrashed()->where('id_municipio', $c->id)->count();
            $c->total_pacientes = Usuario::withTrashed()->where('id_municipio', $c->id)->count();
        }

        return view('municipios.reporte_municipios')->with('consulta', $consulta);
    }

    // Muestra el formulario de alta con la siguiente clave
    public function alta_municipio()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Municipio::withTrashed()->orderBy('id', 'DESC')->take(1)->get();
        $cuantos = count($consulta);

        if ($cuantos == 0) {
            $idsigue = 1;
        } else {
            $idsigue = $consulta[0]->id + 1;
        }

        return view('municipios.alta_municipio')
            ->with('idsigue', $idsigue);
    }

    // Guarda un municipio nuevo
    public function guardar_municipio(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'municipio' => 'required|max:100|unique:municipios,municipio',
        ]);

        $municipio = new Municipio;
        $municipio->municipio = $request->municipio;
        $municipio->save();

        Session::flash('mensaje', "El municipio $request->municipio ha sido dado de alta correctamente.");
        return redirect()->route('reporte_municipios');
    }

    public function modificar_municipio($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Municipio::withTrashed()->select('municipios.id', 'municipios.municipio')
            ->where('id', $id)
            ->get();

        return view('municipios.modificar_municipio')
            ->with('consulta', $consulta[0]);
    }

    public function guardar_cambios_municipio(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // unique ignora su propio id para que pueda guardar el mismo nombre
        $request->validate([
            'id' => 'required|numeric',
            'municipio' => 'required|max:100|unique:municipios,municipio,' . $request->id,
        ]);

        $municipio = Municipio::withTrashed()->find($request->id);
        $municipio->municipio = $request->municipio;
        $municipio->save();

        Session::flash('mensaje', "El municipio $request->municipio ha sido modificado correctamente.");
        return redirect()->route('reporte_municipios');
    }

    public function desactivar_municipio($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $municipio = Municipio::find($id);
        $municipio->delete();

        Session::flash('mensaje', "El municipio ha sido desactivado correctamente.");
        return redirect()->route('reporte_municipios');
    }

    public function activar_municipio($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        Municipio::withTrashed()->where('id', $id)->restore();

        Session::flash('mensaje', "El municipio ha sido activado correctamente.");
        return redirect()->route('reporte_municipios');
    }

    // Solo se borra si ningun medico ni paciente tiene ese municipio
    public function borrar_municipio($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $municipio = Municipio::withTrashed()->find($id);
        $cuantos = Medico::withTrashed()->where('id_municipio', $id)->count() + Usuario::withTrashed()->where('id_municipio', $id)->count();

        if ($cuantos > 0) {
            Session::flash('mensajeerror', 'No se puede borrar el municipio porque tiene médicos o pacientes registrados.');
            return redirect()->route('reporte_municipios');
        }

        $municipio->forceDelete();
        Session::flash('mensaje', "El municipio ha sido borrado del sistema correctamente.");
        return redirect()->route('reporte_municipios');
    }
}
