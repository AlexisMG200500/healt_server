<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Session;
use Carbon\Carbon;
use App\Models\Medico;
use App\Models\Especialidad;
use App\Models\Municipio;
use App\Models\Consulta;
use App\Models\Usuario;
use App\Models\HorarioMedico;

class MedicosController extends Controller
{
  // ! Consulta de medicos (incluye los desactivados para poder activarlos)
  public function consulta_medicos(Request $request){
      // Roles: solo el administrador o el paciente
      if(!in_array(session('sessiontipo'), ['administrador','paciente'])){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $crit = $request['criterio'];
    $medicos = Medico::withTrashed()
    ->join('especialidades', 'medicos.id_especialidad', '=', 'especialidades.id')
    // leftJoin porque el municipio puede venir vacio
    ->leftJoin('municipios', 'medicos.id_municipio', '=', 'municipios.id')
    // Nombre, telefono, email, etc. del medico estan en su cuenta de usuarios
    ->join('usuarios', 'medicos.id_usuario', '=', 'usuarios.id')
    ->select('medicos.*', 'especialidades.especialidad', 'municipios.municipio',
      'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno', 'usuarios.sexo',
      'usuarios.telefono', 'usuarios.email', 'usuarios.fecha_nacimiento')
    ->where(function($q) use ($crit){
      $q->where('usuarios.nombre', 'LIKE', '%'.$crit.'%')
        ->orWhere('usuarios.apellido_paterno', 'LIKE', '%'.$crit.'%')
        ->orWhere('usuarios.apellido_materno', 'LIKE', '%'.$crit.'%')
        ->orWhere('medicos.direccion', 'LIKE', '%'.$crit.'%')
        ->orWhere('municipios.municipio', 'LIKE', '%'.$crit.'%');
    })
    ->orderBy('usuarios.apellido_paterno')
    ->orderBy('usuarios.nombre')
    ->get();
    // Horarios por dia de cada medico (tabla horarios_medico)
    $horarios = HorarioMedico::orderBy('dia_semana')->orderBy('hora_inicio')->get()->groupBy('id_medico');
    return view('medicos.reporte_medicos')->with('medicos', $medicos)->with('crit', $crit)->with('horarios', $horarios);
  }

  // ! Modificar medico
  public function modificar_medicos($idmedico){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $consulta = Medico::withTrashed()
    ->leftJoin('especialidades', 'medicos.id_especialidad', '=', 'especialidades.id')
    ->leftJoin('municipios', 'medicos.id_municipio', '=', 'municipios.id')
    // Los datos personales y la contraseña del medico estan en su cuenta de usuarios
    ->leftJoin('usuarios', 'medicos.id_usuario', '=', 'usuarios.id')
    ->select('medicos.*', 'especialidades.especialidad as especi', 'municipios.municipio as m', 'usuarios.password',
      'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno', 'usuarios.sexo',
      'usuarios.telefono', 'usuarios.email', 'usuarios.fecha_nacimiento')
    ->where('medicos.id', $idmedico)
    ->first();
    $municipios = Municipio::orderBy('municipio')->get();
    $especialidades = Especialidad::orderBy('especialidad')->get();
    return view('medicos.modificar_medicos')
    ->with('consulta', $consulta)
    ->with('municipios', $municipios)
    ->with('especialidades', $especialidades);
  }

  public function cambio_medicos(Request $request){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $medico = Medico::withTrashed()->find($request->id);

    $request->validate([
      'nombre' => 'required',
      'apellido_paterno' => 'required',
      'apellido_materno' => 'required',
      // El correo no se repite en usuarios (puede guardar su mismo correo)
      'email' => 'required|email|unique:usuarios,email,'.$medico->id_usuario,
      'fecha_nacimiento' => 'required|date', // con esta fecha se calcula la edad
      'password' => 'required',
      'precio_consulta' => 'required|numeric', // costo de la consulta
      'direccion' => 'required', // se llena con el mapa
      'latitud' => 'nullable|numeric',
      'longitud' => 'nullable|numeric',
    ]);

    // Foto: solo se cambia si suben una nueva
    $file = $request->file('foto');
    if ($file<>"") {
      $img = $file->getClientOriginalName();
      $fecha = Carbon::now()->format('Ymd');
      $img2 = $fecha.$img;
      \Storage::disk('local')->put($img2, \File::get($file));
      $medico->foto = $img2;
    }

    // En medicos solo quedan los datos del consultorio
    // Direccion completa que llena el mapa de Google
    $medico->direccion = $request->direccion;
    $medico->numero_interior = $request->numero_interior;
    $medico->id_municipio = $request->id_municipio;
    $medico->id_especialidad = $request->id_especialidad;
    $medico->cedula = $request->cedula;
    $medico->precio_consulta = $request->precio_consulta;
    // Latitud y longitud son opcionales
    $medico->latitud = $request->latitud;
    $medico->longitud = $request->longitud;
    $medico->save();

    // Los datos personales se guardan solo en su cuenta de usuarios
    $usuario = Usuario::withTrashed()->find($medico->id_usuario);
    $usuario->nombre = $request->nombre;
    $usuario->apellido_paterno = $request->apellido_paterno;
    $usuario->apellido_materno = $request->apellido_materno;
    $usuario->fecha_nacimiento = $request->fecha_nacimiento;
    $usuario->sexo = $request->sexo;
    $usuario->telefono = $request->telefono;
    $usuario->email = $request->email;
    // Solo se encripta si la contraseña cambio (la vista muestra la encriptada)
    if($request->password != $usuario->password){
      $usuario->password = Hash::make($request->password);
    }
    $usuario->save();

    Session::flash('mensajemodifica', 'El medico ha sido modificado correctamente');
    return redirect()->route('consulta_medicos');
  }

  // ! Activar / desactivar / eliminar
  public function desactivar_medicos($idmedico){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $medicos = Medico::find($idmedico);
    $medicos->delete();
    // Tambien se desactiva su cuenta
    Usuario::where('id', $medicos->id_usuario)->delete();
    Session::flash('mensajedesactiva', "El medico ha sido desactivado");
    return redirect()->route('consulta_medicos');
  }

  public function activar_medicos($idmedico){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    Medico::withTrashed()->where('id', $idmedico)->restore();
    // Tambien se activa su cuenta
    $medico = Medico::find($idmedico);
    Usuario::withTrashed()->where('id', $medico->id_usuario)->restore();
    Session::flash('mensaje', "El medico ha sido activado");
    return redirect()->route('consulta_medicos');
  }

  public function eliminar_medicos($idmedico){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $buscaconsultas = Consulta::withTrashed()->where('id_medico', $idmedico)->get();
    $cuantos = count($buscaconsultas);
    if($cuantos==0){
      // Primero se borra el medico y luego su cuenta de usuarios
      $medico = Medico::withTrashed()->find($idmedico);
      $idusuario = $medico->id_usuario;
      $medico->forceDelete();
      Usuario::withTrashed()->where('id', $idusuario)->forceDelete();
      Session::flash('mensajeerror', "El medico ha sido eliminado correctamente");
    }else{
      Session::flash('mensajeerror', "El medico no se puede eliminar por que tiene registros en otras tablas");
    }
    return redirect()->route('consulta_medicos');
  }

  // ! Descargar la foto del medico
  public function descarga_imagen($img){
      // Roles: solo el administrador o el medico o el paciente
      if(!in_array(session('sessiontipo'), ['administrador','medico','paciente'])){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $pathtoFile = public_path('archivos/'.$img);
    return response()->download($pathtoFile);
  }
}
