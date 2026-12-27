<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoSangre;
use App\Models\Usuario;
use Session;

class TipoSangreController extends Controller
{
    // Muestra el formulario de alta con la siguiente clave
    public function alta_tipo_sangre()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = TipoSangre::withTrashed()->orderBy('id', 'DESC')->take(1)->get();
        $cuantos = count($consulta);

        if ($cuantos == 0) {
            $idsigue = 1;
        } else {
            $idsigue = $consulta[0]->id + 1;
        }

        return view('tipo_sangre.alta_tipo_sangre')
            ->with('idsigue', $idsigue);
    }

    // Guarda un tipo de sangre nuevo
    public function guardar_tipo_sangre(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'tipos' => 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,i,ó,ú,ü,Á,É,Í,Ó,Ú,Ü,+,-]+$/',
        ]);

        $tiposangre = new TipoSangre;
        $tiposangre->id = $request->id;
        $tiposangre->tipo = $request->tipos;
        $tiposangre->save();

        Session::flash('mensaje', "El tipo de sangre  ha sido dado de alta correctamente.");
        return redirect()->route('reporte_tipos_sangre');
    }

    // Lista todos los tipos de sangre (activos y desactivados)
    public function reporte_tipos_sangre()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = TipoSangre::withTrashed()->select('tipos_sangre.id', 'tipos_sangre.tipo', 'tipos_sangre.deleted_at')
            ->orderBy('tipos_sangre.id')
            ->get();

        return view('tipo_sangre.reporte_tipos_sangre')->with('consulta', $consulta);
    }

    public function desactivar_tipo_sangre($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $tiposangre = TipoSangre::find($id);
        $tiposangre->delete();

        Session::flash('mensaje', "El tipo de sangre ah sido desactivado correctamete.");
        return redirect()->route('reporte_tipos_sangre');
    }

    public function activar_tipo_sangre($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        TipoSangre::withTrashed()->where('id', $id)->restore();

        Session::flash('mensaje', "El tipo de sangre ha sido activado correctamente.");
        return redirect()->route('reporte_tipos_sangre');
    }

    // Solo se borra si ningún usuario (paciente) tiene ese tipo de sangre
    public function borrar_tipo_sangre($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $tiposangre = TipoSangre::withTrashed()->find($id);
        $buscatiposangre = Usuario::withTrashed()->where('id_tipo_sangre', $id)->get();
        $cuantos = count($buscatiposangre);

        if ($cuantos == 0) {
            $tiposangre->forceDelete();
            Session::flash('mensaje', "El tipo de sangre  ha sido borrado del sistema correctamente.");
            return redirect()->route('reporte_tipos_sangre');
        } else {
            Session::flash('mensaje2', "El tipo de sangre no puede eliminarse del sistema porque un paciente tiene este tipo de sangre.");
            return redirect()->route('reporte_tipos_sangre');
        }
    }

    public function modificar_tipo_sangre($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = TipoSangre::withTrashed()->select('tipos_sangre.id', 'tipos_sangre.tipo')
            ->where('id', $id)
            ->get();
        $tipos_sangre = TipoSangre::all();

        return view('tipo_sangre.modificar_tipo_sangre')
            ->with('consulta', $consulta[0])
            ->with('tipos_sangre', $tipos_sangre);
    }

    public function guardar_cambios_tipo_sangre(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id' => 'required|numeric',
            'tipos' => 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,i,ó,ú,ü,Á,É,Í,Ó,Ú,Ü,+,-]+$/',
        ]);

        $tiposangre = TipoSangre::withTrashed()->find($request->id);
        $tiposangre->tipo = $request->tipos;
        $tiposangre->save();

        Session::flash('mensaje', "El tipo $request->tipos ha sido dado modificado correctamente.");
        return redirect()->route('reporte_tipos_sangre');
    }
}
