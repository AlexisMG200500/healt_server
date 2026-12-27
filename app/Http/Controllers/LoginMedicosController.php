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
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class LoginMedicosController extends Controller
{
  public function login_medico(){
    return view('login.login_medicos');
  }

  public function valida_medico(Request $request){
    $email = $request->email;      
    $password = $request->password;
    
    $validated = $request->validate([
      'email'=>'required|email',
      'password'=>'required',
    ]);

    $email = $validated['email'];
    $password = $validated['password'];

    // La contraseña del medico esta en su cuenta de la tabla usuarios (tipo medico)
    $cuenta = Usuario::where('email','=',$email)->where('tipo_usuario','=','medico')->get();

    if(count($cuenta) == 0 || !Hash::check($password, $cuenta[0]->password)) {
      Session::flash('error', 'El usuario no existe o la contraseña no es correcta');
      return redirect()->route('login_medico');
    }

    // Datos del medico ligado a esa cuenta
    $consulta = Medico::where('id_usuario','=',$cuenta[0]->id)->get();

    if(count($consulta) == 0) {
      Session::flash('error', 'El usuario no existe o la contraseña no es correcta');
      return redirect()->route('login_medico');
    }else{
      Session::put('sessionmedico', $consulta[0]->nombre . ' ' .$consulta[0]->apellido_paterno . ' ' .$consulta[0]->apellido_materno);
      Session::put('sessionnombre', $consulta[0]->nombre);
      Session::put('sessiontipom', $consulta[0]->tipo);
      Session::put('sessionemail',$consulta[0]->email);
      Session::put('sessionidmedico', $consulta[0]->id); // para ver solo sus consultas
      Session::put('sessiontipo', $cuenta[0]->tipo_usuario);
      Session::put('sessionidusuario', $cuenta[0]->id);
      // return $consulta;
      return redirect('perfil');
    }
  }
  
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

    $consulta = Medico::select('medicos.id as id_medico', 'medicos.nombre', 'medicos.apellido_paterno',
    'medicos.apellido_materno', 'medicos.sexo', 'medicos.telefono', 'medicos.email','medicos.foto','especialidades.especialidad')
    ->where('medicos.email','=',$sessionemail)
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
      'id_municipio'=>'required'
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
    // Solo se encripta si escribieron una contraseña nueva
    // (si no la cambiaron, llega la misma ya encriptada y se deja igual)
    if($request->password != $usuario->password){
      $usuario->password = Hash::make($request->password);
    }
    $usuario->save();

    Session::flash('mensaje','Usuario Modificado');

    return redirect()->route('perfil');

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
    ->select('medicos.*','especialidades.especialidad')->get();
    // return $medicos;
    return view('medicos.reporte_medicos')->with('medicos',$medicos);
  }

  public function alta_medicos(){
    $especialidades = Especialidad::orderBy('especialidad','asc')->get();
    return view('login.alta_medico')->with('especialidades',$especialidades);      
  }

  public function guardar_medico(Request $request){
    $request->validate([
      'nombre'=>'required',
      'apellido_paterno'=>'required',
      'apellido_materno'=>'required', // tambien se guarda en su cuenta de usuarios
      'telefono'=>'required',
      'email'=>'required|email|unique:usuarios,email', // el correo no se puede repetir (ni con pacientes)
      'password'=>'required',
      'id_especialidad'=>'required',
      'sexo'=>'required|in:M,F', // solo cabe 1 letra en la columna sexo
      'precio_consulta'=>'required|numeric', // costo de la consulta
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

    // Primero se crea su cuenta en usuarios (ahi queda la contraseña)
    $usuario = new Usuario();
    $usuario->nombre = $request->nombre;
    $usuario->apellido_paterno = $request->apellido_paterno;
    $usuario->apellido_materno = $request->apellido_materno;
    $usuario->sexo = $request->sexo;
    $usuario->telefono = $request->telefono;
    $usuario->email = $request->email;
    $usuario->password = Hash::make($request->password);
    $usuario->tipo_usuario = 'medico';
    $usuario->save();

    $medico = new Medico();
    $medico->id_usuario = $usuario->id; // se liga con su cuenta
    $medico->nombre = $request->nombre; 
    $medico->apellido_paterno = $request->apellido_paterno; 
    $medico->apellido_materno = $request->apellido_materno; 
    $medico->localidad = $request->localidad; 
    $medico->telefono = $request->telefono; 
    $medico->sexo = $request->sexo; 
    $medico->cedula = $request->cedula; 
    $medico->hora_entrada = $request->hora_entrada; 
    $medico->hora_salida= $request->hora_salida; 
    $medico->precio_consulta = $request->precio_consulta; 
    $medico->direccion_clinica = $request->direccion_clinica; 
    $medico->email = $request->email; 
    $medico->id_especialidad = $request->id_especialidad; 
    $medico->latitud = $request->latitud; 
    $medico->longitud = $request->longitud; 
    $medico->foto = $img2;
    $medico->save();
    Session::flash('mensaje','Medico creado');
    return redirect()->route('login_medico');
  }

  public function medicos_pdf(){
      // Roles: solo el administrador
      if(session('sessiontipo') != 'administrador'){
          Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
          return redirect('principal');
      }
    $medicos = Medico::withTrashed()
    ->join('especialidades','medicos.id_especialidad','=','especialidades.id')
    ->select('medicos.*','especialidades.especialidad')
    ->get();

    $pdf = PDF::loadView('medicos.medicos_pdf',compact('medicos'));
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

  // ! Recuperar contraseña de medicos
  public function recuperar_contrasena_medico(){
    return view('login.recuperar_contrasena_medico');
  }

  public function restaurar_contrasena_medico(Request $req){
    $email  = $req['email'];
    $asunto = "Recuperación de contraseña";

    // La contraseña del medico esta en su cuenta de usuarios (tipo medico)
    $medico = Usuario::where('email', $email)->where('tipo_usuario', 'medico')->first();
    if($medico != null){
      $letras = "abcdefghijklmnopqrstuvwxyz0123456789";
      $nuevopw = substr(str_shuffle($letras),0,8);
      $medico->password = Hash::make($nuevopw);
      $medico->save();

      // Envio de email con la nueva contraseña (los datos del correo salen del .env)
      $datos = array('destinatario'=>$email, 'nuevopw'=>$nuevopw);

      Mail::send('login.correo_restaurar_contrasena', $datos, function($msj) use($email, $asunto){
        $msj->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        $msj->subject($asunto);
        $msj->to($email);
      });

      Session::flash('mensaje','Revise su correo electronico');
      return redirect()->route('login_medico');
    }else{
      return redirect('recuperar_contrasena_medico')->with('estado', 'El correo no se encuentra en nuestros registros');
    }
  }
  

}