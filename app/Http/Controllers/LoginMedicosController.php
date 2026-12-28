<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\Medico;
use App\Models\Especialidad;
use App\Models\Usuario;
use App\Models\Municipio;
use Maatwebsite\Excel\Excel;
use PDF;
use App\Exports\UsuariosExport;
use App\Exports\MedicosExport;
use App\Models\TipoSangre;
use App\Models\Antecedente;
use App\Models\Consulta;
use App\Models\HorarioMedico;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class LoginMedicosController extends Controller
{
  // El login es uno solo para todos (LoginController@valida)

  public function perfil(){
      // Roles: solo el medico
      if(session('sessiontipo') != 'medico'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $sessionmedico = session('sessionmedico');
    $sessionnombre = session('sessionnombre');
    $sessiontipom = session('sessiontipom');
    $sessionemail = session('sessionemail');

    // Los datos personales del medico estan en su cuenta de usuarios
    $consulta = Medico::select('medicos.id as id_medico', 'usuarios.nombre', 'usuarios.apellido_paterno',
    'usuarios.apellido_materno', 'usuarios.sexo', 'usuarios.telefono', 'usuarios.email','usuarios.fecha_nacimiento','medicos.foto','especialidades.especialidad')
    ->join('usuarios','medicos.id_usuario','=','usuarios.id')
    ->where('usuarios.email','=',$sessionemail)
    ->join('especialidades','especialidades.id','=','medicos.id_especialidad')
    ->get();

    // La edad se calcula con la fecha de nacimiento y el tipo de sangre sale de la tabla tipos_sangre
    // Solo cuentas de tipo paciente (leftJoin porque el tipo de sangre puede venir vacio)
    $usuarios = Usuario::orderBy('apellido_paterno','asc')
    ->withTrashed()
    ->where('usuarios.tipo_usuario','=','paciente')
    ->leftJoin('tipos_sangre','tipos_sangre.id','=','usuarios.id_tipo_sangre')
    ->select('usuarios.*','tipos_sangre.tipo as tipo_sangre',
    DB::raw('TIMESTAMPDIFF(YEAR, usuarios.fecha_nacimiento, CURDATE()) as edad'))
    ->get();


    // return $consulta;
    // return $usuarios;

    return view ("medicos/perfil")->with('consulta',$consulta)->with('usuarios',$usuarios);
  }

  public function cerrar_sesion(){
    Session::forget('sessionmedico');
    Session::forget('sessionnombre');
    Session::forget('sessiontipom');
    Session::forget('sessionemail');
    Session::flush();
    Session::flash('error','Sesión cerrada correctamente');
    return redirect()->route('/');
  }

  public function modificar_usuario($id){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $usuario = Usuario::select('usuarios.*','municipios.id as id_municipio','municipios.municipio')
    ->join('municipios','municipios.id','=','usuarios.id_municipio')
    ->where('usuarios.id','=',$id)->first();
    $municipios = Municipio::all();
    // Lista de tipos de sangre para el select
    $tipos_sangre = TipoSangre::orderBy('id')->get();
    // return $usuario;
    return view('pacientes.modificar_usuario')->with('usuario',$usuario)->with('municipios',$municipios)->with('tipos_sangre',$tipos_sangre);
  }

  public function usuario_modificado(Request $request){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $request->validate([
      'nombre'=> 'required|regex:/^[A-Z][A-Z,a-z,á,é,í,ó,ú,ü,ñ, ]+$/',
      'apellido_paterno'=> 'required|regex:/^[A-Z][A-Z,a-z,á,é,í,ó,ú,ü,ñ, ]+$/',
      'apellido_materno'=> 'required|regex:/^[A-Z][A-Z,a-z,á,é,í,ó,ú,ü,ñ, ]+$/',
      'email'=>'required|email|unique:usuarios,email,'.$request->id, // puede guardar su mismo correo
      'fecha_nacimiento'=>'required', // con esta fecha se calcula la edad
      'telefono'=>'required|regex:/^[0-9{10}]+$/',
      'id_tipo_sangre'=>'required',
      'password'=>'required',
      'id_municipio'=>'required',
      'direccion'=>'nullable' // domicilio elegido en el mapa
    ]);

    $usuario = Usuario::find($request->id);
    $usuario->nombre = $request->nombre;
    $usuario->apellido_paterno = $request->apellido_paterno;
    $usuario->apellido_materno = $request->apellido_materno;
    $usuario->fecha_nacimiento = $request->fecha_nacimiento;
    $usuario->sexo = $request->sexo;
    $usuario->telefono = $request->telefono;
    $usuario->id_tipo_sangre = $request->id_tipo_sangre;
    $usuario->id_municipio = $request->id_municipio;
    $usuario->email = $request->email;
    // Domicilio del mapa de Google
    $usuario->direccion = $request->direccion;
    $usuario->latitud = $request->latitud;
    $usuario->longitud = $request->longitud;
    // Solo se encripta si escribieron una contraseña nueva
    // (si no la cambiaron, llega la misma ya encriptada y se deja igual)
    if($request->password != $usuario->password){
      $usuario->password = Hash::make($request->password);
    }
    $usuario->save();

    Session::flash('mensaje','Usuario Modificado');

    return redirect()->route('consulta_usuarios');

  }

  public function desactivar_usuario($id){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $usuario = Usuario::find($id);
    $usuario->delete();
    Session::flash('mensajedesactiva','El paciente ha sido desactivado');
    return redirect()->back();
  }

  public function activar_usuario($id){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $usuario = Usuario::withTrashed()->where('id', $id)->restore();
    Session::flash('mensaje','El paciente ha sido activado');
    return redirect()->back();    
  }
  
  public function eliminar_usuario($id){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    // Si el paciente tiene consultas no se puede borrar
    if(Consulta::withTrashed()->where('id_paciente', $id)->count() > 0){
      Session::flash('mensajeerror','No se puede borrar el paciente porque tiene consultas registradas.');
      return redirect()->back();
    }
    // Primero se borra su historial clinico (antecedentes) para que no falle la llave foranea
    Antecedente::withTrashed()->where('id_paciente', $id)->forceDelete();
    $usuario = Usuario::withTrashed()->where('id', $id);
    $usuario->forceDelete();
    Session::flash('mensajeerror','El paciente ha sido borrado del sistema correctamente.');
    return redirect()->back();    
  }

  private $excel;
  public function __construct(Excel $excel){
    $this->excel = $excel;      
  }

  public function pacientes_export(){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    return $this->excel->download(new UsuariosExport, 'usuarios.xlsx');      
  }

  public function pacientes_pdf(){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    // Los pacientes son la tabla usuarios
    // El tipo de sangre sale de la tabla tipos_sangre
    $pacientes = Usuario::withTrashed()
    ->where('usuarios.tipo_usuario','=','paciente') // solo pacientes
    ->leftJoin('tipos_sangre','tipos_sangre.id','=','usuarios.id_tipo_sangre')
    ->select('usuarios.id','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno','usuarios.sexo','tipos_sangre.tipo as tipo_sangre','usuarios.telefono','usuarios.email')->get();
    
    $pdf = PDF::loadView('pacientes.pacientes_pdf',compact('pacientes'));
    return $pdf->stream('pdf_pacientes.pdf');

  }

  // ! Medicos
  public function reporte_medicos(){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $medicos = Medico::join('especialidades', 'medicos.id_especialidad', '=', 'especialidades.id')
    ->leftJoin('municipios', 'medicos.id_municipio', '=', 'municipios.id') // municipio puede venir vacio
    ->join('usuarios', 'medicos.id_usuario', '=', 'usuarios.id') // datos personales del medico
    ->select('medicos.*','especialidades.especialidad','municipios.municipio',
      'usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno','usuarios.sexo',
      'usuarios.telefono','usuarios.email','usuarios.fecha_nacimiento')
    ->orderBy('usuarios.apellido_paterno')->orderBy('usuarios.nombre')->get();
    // Horarios por dia de cada medico (tabla horarios_medico)
    $horarios = HorarioMedico::orderBy('dia_semana')->orderBy('hora_inicio')->get()->groupBy('id_medico');
    // return $medicos;
    return view('medicos.reporte_medicos')->with('medicos',$medicos)->with('horarios',$horarios);
  }

  public function alta_medicos(){
    $especialidades = Especialidad::orderBy('especialidad','asc')->get();
    $municipios = Municipio::orderBy('municipio')->get();
    return view('login.alta_medico')->with('especialidades',$especialidades)->with('municipios',$municipios);      
  }

  public function guardar_medico(Request $request){
    $request->validate([
      'nombre'=>'required',
      'apellido_paterno'=>'required',
      'apellido_materno'=>'required', // tambien se guarda en su cuenta de usuarios
      'telefono'=>'required',
      'email'=>'required|email|unique:usuarios,email', // el correo no se puede repetir (ni con pacientes)
      'fecha_nacimiento'=>'required|date', // con esta fecha se calcula la edad
      'password'=>'required',
      'id_especialidad'=>'required',
      'sexo'=>'required|in:M,F', // solo cabe 1 letra en la columna sexo
      'precio_consulta'=>'required|numeric', // costo de la consulta
      'direccion'=>'required', // se llena con el mapa
      'latitud'=>'nullable|numeric',
      'longitud'=>'nullable|numeric',
    ]);
    
    $file = $request->file('foto');
    if ($file<>"") {
      $img = $file->getClientOriginalName();
      $fecha = Carbon::now()->format('Ymd');
      $img2 = $fecha.$img;
      \Storage::disk('local')->put($img2, \File::get($file));      
    }else{
      $img2 = 'sinfoto.jpg';
    }

    // Primero se crea su cuenta en usuarios (ahi quedan sus datos personales y la contraseña)
    $usuario = new Usuario();
    $usuario->nombre = $request->nombre;
    $usuario->apellido_paterno = $request->apellido_paterno;
    $usuario->apellido_materno = $request->apellido_materno;
    $usuario->fecha_nacimiento = $request->fecha_nacimiento;
    $usuario->sexo = $request->sexo;
    $usuario->telefono = $request->telefono;
    $usuario->email = $request->email;
    $usuario->password = Hash::make($request->password);
    $usuario->tipo_usuario = 'medico';
    $usuario->save();

    $medico = new Medico();
    $medico->id_usuario = $usuario->id; // se liga con su cuenta
    // En medicos solo quedan los datos del consultorio (los horarios van en "Horarios")
    $medico->cedula = $request->cedula; 
    $medico->precio_consulta = $request->precio_consulta; 
    // Direccion completa que llena el mapa de Google
    $medico->direccion = $request->direccion; 
    $medico->numero_interior = $request->numero_interior; 
    $medico->id_municipio = $request->id_municipio; 
    $medico->id_especialidad = $request->id_especialidad; 
    $medico->latitud = $request->latitud; 
    $medico->longitud = $request->longitud;
    $medico->foto = $img2;
    $medico->save();
    Session::flash('mensaje','Medico creado');
    return redirect()->route('vista_login'); // un solo login para todos
  }

  public function medicos_pdf(){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $medicos = Medico::withTrashed()
    ->join('especialidades','medicos.id_especialidad','=','especialidades.id')
    ->join('usuarios','medicos.id_usuario','=','usuarios.id') // datos personales del medico
    ->select('medicos.*','especialidades.especialidad',
      'usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno','usuarios.sexo',
      'usuarios.telefono','usuarios.email','usuarios.fecha_nacimiento')
    ->orderBy('usuarios.apellido_paterno')->orderBy('usuarios.nombre')
    ->get();
    // Horarios por dia de cada medico (tabla horarios_medico)
    $horarios = HorarioMedico::orderBy('dia_semana')->orderBy('hora_inicio')->get()->groupBy('id_medico');

    $pdf = PDF::loadView('medicos.medicos_pdf',compact('medicos','horarios'));
    return $pdf->stream('pdf_medicos.pdf');    
  }

  public function medicos_export(){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    return $this->excel->download(new MedicosExport, 'Medicos.xlsx');
  }

  // Recuperar contraseña es una sola para todos (LoginController@restaurar_contrasena)
}
