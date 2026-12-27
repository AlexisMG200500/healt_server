<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EncuestaCovid;
use App\Models\Usuario;
use App\Models\Pregunta;
use App\Models\Respuesta;
use Illuminate\Support\Facades\DB;
use Session;

class EncuestaController extends Controller
{
    // Muestra la encuesta (si no hay paciente en sesión se manda la lista de usuarios para elegir)
    public function encuesta_covid ()
    {
        // Roles: solo el administrador o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Solo los pacientes
        $usuarios = Usuario::where('tipo_usuario', 'paciente')->orderBy('nombre')->get();
        // Preguntas activas (sin las desactivadas) ordenadas por orden
        $preguntas = Pregunta::orderBy('orden')->get();

        return view('encuesta_covid/encuesta_covid')
            ->with('usuarios', $usuarios)
            ->with('preguntas', $preguntas);
    }

    // Guarda las respuestas de la encuesta
    public function guardar_encuesta(Request $request)
    {
        // Roles: solo el administrador o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Todas las preguntas activas deben contestarse con si o no
        $preguntas = Pregunta::orderBy('orden')->get();
        $reglas = ['id_usuario' => 'required|numeric'];
        foreach ($preguntas as $pregunta) {
            $reglas['respuesta.' . $pregunta->id] = 'required|in:si,no';
        }
        $request->validate($reglas);

        // Si el paciente inició sesión se usa su id, si no el que se eligió en la lista
        if (session('sessiontipo') == 'paciente') {
            $idusuario = session('sessionidusuario');
        } else {
            $idusuario = $request->id_usuario;
        }

        // Si contestó "sí" a alguna pregunta no es apto
        $resultado = 'apto';
        foreach ($preguntas as $pregunta) {
            if ($request->respuesta[$pregunta->id] == 'si') {
                $resultado = 'no apto';
            }
        }

        $encuesta = new EncuestaCovid;
        $encuesta->id_usuario = $idusuario;
        $encuesta->fecha = now();
        $encuesta->resultado = $resultado;
        $encuesta->save();

        // Una fila en respuestas por cada pregunta
        foreach ($preguntas as $pregunta) {
            $respuesta = new Respuesta;
            $respuesta->id_encuesta = $encuesta->id;
            $respuesta->id_pregunta = $pregunta->id;
            $respuesta->respuesta = ($request->respuesta[$pregunta->id] == 'si');
            $respuesta->save();
        }

        if ($resultado == 'apto') {
            Session::flash('mensaje', "Encuesta guardada. Resultado: APTO, puedes asistir a tu consulta.");
        } else {
            Session::flash('mensaje2', "Encuesta guardada. Resultado: NO APTO, contestaste sí a algún síntoma, consulta a tu médico antes de asistir.");
        }
        return redirect()->route('encuesta_covid');
    }

    // Lista las encuestas con el nombre del paciente
    public function reporte_encuestas()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = EncuestaCovid::join('usuarios', 'encuestas_covid.id_usuario', '=', 'usuarios.id')
            ->leftJoin('respuestas', 'encuestas_covid.id', '=', 'respuestas.id_encuesta')
            ->select('encuestas_covid.id', 'encuestas_covid.fecha', 'encuestas_covid.resultado', 'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno',
                DB::raw('SUM(respuestas.respuesta) as cuantossi'), DB::raw('COUNT(respuestas.id) as cuantas'))
            ->groupBy('encuestas_covid.id', 'encuestas_covid.fecha', 'encuestas_covid.resultado', 'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno')
            ->orderBy('encuestas_covid.fecha', 'DESC')
            ->get();

        return view('encuesta_covid.reporte_encuestas')->with('consulta', $consulta);
    }

    // Detalle de una encuesta: cada pregunta con su respuesta
    public function ver_encuesta($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = EncuestaCovid::join('usuarios', 'encuestas_covid.id_usuario', '=', 'usuarios.id')
            ->select('encuestas_covid.*', 'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno')
            ->where('encuestas_covid.id', $id)
            ->get();

        // El join trae también las preguntas desactivadas que ya se habían contestado
        $respuestas = Respuesta::join('preguntas', 'respuestas.id_pregunta', '=', 'preguntas.id')
            ->select('respuestas.respuesta', 'preguntas.pregunta', 'preguntas.orden')
            ->where('respuestas.id_encuesta', $id)
            ->orderBy('preguntas.orden')
            ->get();

        return view('encuesta_covid.ver_encuesta')
            ->with('consulta', $consulta[0])
            ->with('respuestas', $respuestas);
    }

    // Borra una encuesta (sus respuestas se borran en cascada)
    public function borrar_encuesta($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $encuesta = EncuestaCovid::find($id);
        $encuesta->delete();

        Session::flash('mensaje', "La encuesta ha sido borrada correctamente.");
        return redirect()->route('reporte_encuestas');
    }
}
