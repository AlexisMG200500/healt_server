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

class MedicosController extends Controller
{
  // ! Consulta de medicos (incluye los desactivados para poder activarlos)
  public function consulta_medicos(Request $request){
    $crit = $request['criterio'];
    $medicos = Medico::withTrashed()
    ->join('especialidades', 'medicos.id_especialidad', '=', 'especialidades.id')
    ->select('medicos.*', 'especialidades.especialidad')
    ->where(function($q) use ($crit){
      $q->where('medicos.nombre', 'LIKE', '%'.$crit.'%')
        ->orWhere('medicos.apellido_paterno', 'LIKE', '%'.$crit.'%')
        ->orWhere('medicos.apellido_materno', 'LIKE', '%'.$crit.'%')
        ->orWhere('medicos.localidad', 'LIKE', '%'.$crit.'%')
        ->orWhere('medicos.direccion_clinica', 'LIKE', '%'.$crit.'%');
    })
    ->orderBy('medicos.apellido_paterno')
    ->get();
    return view('medicos.reporte_medicos')->with('medicos', $medicos)->with('crit', $crit);
  }

  // ! Modificar medico
  public function modificar_medicos($idmedico){
    $consulta = Medico::withTrashed()
    ->leftJoin('especialidades', 'medicos.id_especialidad', '=', 'especialidades.id')
    ->leftJoin('municipios', 'medicos.id_municipio', '=', 'municipios.id')
    ->select('medicos.*', 'especialidades.especialidad as especi', 'municipios.municipio as m')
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
    $request->validate([
      'nombre' => 'required',
      'apellido_paterno' => 'required',
      'email' => 'required|email',
      'password' => 'required',
    ]);

    $medico = Medico::withTrashed()->find($request->id);

    // Foto: solo se cambia si suben una nueva
    $file = $request->file('img');
    if ($file<>"") {
      $img = $file->getClientOriginalName();
      $fecha = Carbon::now()->format('Ymd');
      $img2 = $fecha.$img;
      \Storage::disk('local')->put($img2, \File::get($file));
      $medico->img = $img2;
    }

    $medico->nombre = $request->nombre;
    $medico->apellido_paterno = $request->apellido_paterno;
    $medico->apellido_materno = $request->apellido_materno;
    $medico->edad = $request->edad;
    $medico->telefono = $request->telefono;
    $medico->email = $request->email;
    // Solo se encripta si la contraseña cambio (la vista muestra la encriptada)
    if($request->password != $medico->password){
      $medico->password = Hash::make($request->password);
    }
    $medico->sexo = $request->sexo;
    $medico->calle = $request->calle;
    $medico->numero_exterior = $request->numero_exterior;
    $medico->numero_interior = $request->numero_interior;
    $medico->id_municipio = $request->id_municipio;
    $medico->id_especialidad = $request->id_especialidad;
    $medico->colonia = $request->colonia;
    $medico->hora_entrada = $request->hora_entrada;
    $medico->hora_salida = $request->hora_salida;
    $medico->save();

    Session::flash('mensajemodifica', 'El medico ha sido modificado correctamente');
    return redirect()->route('consulta_medicos');
  }

  // ! Activar / desactivar / eliminar
  public function desactivar_medicos($idmedico){
    $medicos = Medico::find($idmedico);
    $medicos->delete();
    Session::flash('mensajedesactiva', "El medico ha sido desactivado");
    return redirect()->route('consulta_medicos');
  }

  public function activar_medicos($idmedico){
    Medico::withTrashed()->where('id', $idmedico)->restore();
    Session::flash('mensaje', "El medico ha sido activado");
    return redirect()->route('consulta_medicos');
  }

  public function eliminar_medicos($idmedico){
    $buscaconsultas = Consulta::withTrashed()->where('id_medico', $idmedico)->get();
    $cuantos = count($buscaconsultas);
    if($cuantos==0){
      Medico::withTrashed()->find($idmedico)->forceDelete();
      Session::flash('mensajeerror', "El medico ha sido eliminado correctamente");
    }else{
      Session::flash('mensajeerror', "El medico no se puede eliminar por que tiene registros en otras tablas");
    }
    return redirect()->route('consulta_medicos');
  }

  // ! Descargar la foto del medico
  public function descarga_imagen($img){
    $pathtoFile = public_path('archivos/'.$img);
    return response()->download($pathtoFile);
  }
}
