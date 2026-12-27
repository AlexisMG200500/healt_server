<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pregunta;
use App\Models\Respuesta;
use Session;

class PreguntasController extends Controller
{
    // Muestra el formulario de alta con la siguiente clave y el siguiente orden
    public function alta_pregunta()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Pregunta::withTrashed()->orderBy('id', 'DESC')->take(1)->get();
        $cuantos = count($consulta);

        if ($cuantos == 0) {
            $idsigue = 1;
        } else {
            $idsigue = $consulta[0]->id + 1;
        }

        // El orden que sigue es el mayor + 1
        $ordensigue = Pregunta::withTrashed()->max('orden') + 1;

        return view('preguntas.alta_pregunta')
            ->with('idsigue', $idsigue)
            ->with('ordensigue', $ordensigue);
    }

    // Guarda una pregunta nueva
    public function guardar_pregunta(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'pregunta' => 'required|max:255',
            'orden' => 'required|integer|min:1',
        ]);

        $pregunta = new Pregunta;
        $pregunta->id = $request->id;
        $pregunta->pregunta = $request->pregunta;
        $pregunta->orden = $request->orden;
        $pregunta->save();

        Session::flash('mensaje', "La pregunta ha sido dada de alta correctamente.");
        return redirect()->route('reporte_preguntas');
    }

    // Lista todas las preguntas (activas y desactivadas) ordenadas por orden
    public function reporte_preguntas()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Pregunta::withTrashed()->select('preguntas.id', 'preguntas.pregunta', 'preguntas.orden', 'preguntas.deleted_at')
            ->orderBy('preguntas.orden')
            ->get();

        return view('preguntas.reporte_preguntas')->with('consulta', $consulta);
    }

    public function desactivar_pregunta($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $pregunta = Pregunta::find($id);
        $pregunta->delete();

        Session::flash('mensaje', "La pregunta ha sido desactivada correctamente.");
        return redirect()->route('reporte_preguntas');
    }

    public function activar_pregunta($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        Pregunta::withTrashed()->where('id', $id)->restore();

        Session::flash('mensaje', "La pregunta ha sido activada correctamente.");
        return redirect()->route('reporte_preguntas');
    }

    // Solo se borra si ninguna encuesta tiene respuestas de esa pregunta
    public function borrar_pregunta($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $pregunta = Pregunta::withTrashed()->find($id);
        $buscarespuestas = Respuesta::where('id_pregunta', $id)->get();
        $cuantos = count($buscarespuestas);

        if ($cuantos == 0) {
            $pregunta->forceDelete();
            Session::flash('mensaje', "La pregunta ha sido borrada del sistema correctamente.");
            return redirect()->route('reporte_preguntas');
        } else {
            Session::flash('mensaje2', "La pregunta no puede eliminarse del sistema porque ya tiene respuestas en alguna encuesta.");
            return redirect()->route('reporte_preguntas');
        }
    }

    public function modificar_pregunta($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Pregunta::withTrashed()->select('preguntas.id', 'preguntas.pregunta', 'preguntas.orden')
            ->where('id', $id)
            ->get();

        return view('preguntas.modificar_pregunta')
            ->with('consulta', $consulta[0]);
    }

    public function guardar_cambios_pregunta(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id' => 'required|numeric',
            'pregunta' => 'required|max:255',
            'orden' => 'required|integer|min:1',
        ]);

        $pregunta = Pregunta::withTrashed()->find($request->id);
        $pregunta->pregunta = $request->pregunta;
        $pregunta->orden = $request->orden;
        $pregunta->save();

        Session::flash('mensaje', "La pregunta ha sido modificada correctamente.");
        return redirect()->route('reporte_preguntas');
    }
}
