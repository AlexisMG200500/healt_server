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
use App\Models\Paciente;
use Carbon\Carbon;


class LoginMedicosController extends Controller
{
  public function login_medico(){
    return view('login.loginmedicos');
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

    $consulta = Medico::where('email','=',$email)->get();

    if(count($consulta) == 0 || !Hash::check($password, $consulta[0]->password)) {
      Session::flash('error', 'El usuario no existe o la contraseña no es correcta');
      return redirect()->route('login_medico');
    }else{
      Session::put('sessionmedico', $consulta[0]->nombre . ' ' .$consulta[0]->appaterno . ' ' .$consulta[0]->apmaterno);
      Session::put('sessionnombre', $consulta[0]->nombre);
      Session::put('sessiontipom', $consulta[0]->tipo);
      Session::put('sessionemail',$consulta[0]->email);
      Session::put('sessiontipo', 'administrador'); // por ahora todos son administradores
      // return $consulta;
      return redirect('perfil');
    }
  }
  
  public function perfil(){
    $sessionmedico = session('sessionmedico');
    $sessionnombre = session('sessionnombre');
    $sessiontipom = session('sessiontipom');
    $sessionemail = session('sessionemail');

    $consulta = Medico::select('medicos.id as id_medico', 'medicos.nombre', 'medicos.apellido_paterno',
    'medicos.apellido_materno', 'medicos.sexo', 'medicos.telefono', 'medicos.email','medicos.password','medicos.foto','especialidades.especialidad')
    ->where('medicos.email','=',$sessionemail)
    ->join('especialidades','especialidades.id','=','medicos.id_especialidad')
    ->get();

    $usuarios = Usuario::orderBy('apellido_paterno','asc')
    ->withTrashed()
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
    $usuario = Usuario::select('usuarios.*','municipios.id as id_municipio','municipios.municipio')
    ->join('municipios','municipios.id','=','usuarios.id_municipio')
    ->where('usuarios.id','=',$id)->first();
    $municipios = Municipio::all();
    // return $usuario;
    return view('pacientes.modifica_pacientes')->with('usuario',$usuario)->with('municipios',$municipios);
  }

  public function usuario_modificado(Request $request){
    $request->validate([
      'nombre'=> 'required|regex:/^[A-Z][A-Z,a-z,á,é,í,ó,ú,ü,ñ, ]+$/',
      'apellido_paterno'=> 'required|regex:/^[A-Z][A-Z,a-z,á,é,í,ó,ú,ü,ñ, ]+$/',
      'apellido_materno'=> 'required|regex:/^[A-Z][A-Z,a-z,á,é,í,ó,ú,ü,ñ, ]+$/',
      'email'=>'required|email',
      'edad'=>'required',
      'telefono'=>'required|regex:/^[0-9{10}]+$/',
      'tipo_sangre'=>'required',
      'password'=>'required',
      'id_municipio'=>'required'
    ]); 

    $usuario = Usuario::find($request->id);
    $usuario->nombre = $request->nombre;
    $usuario->apellido_paterno = $request->apellido_paterno;
    $usuario->apellido_materno = $request->apellido_materno;
    $usuario->fecha_nacimiento = $request->fecha_nacimiento;
    $usuario->edad = $request->edad;
    $usuario->sexo = $request->sexo;
    $usuario->telefono = $request->telefono;
    $usuario->tipo_sangre = $request->tipo_sangre;
    $usuario->id_municipio = $request->id_municipio;
    $usuario->email = $request->email;
    $usuario->password = $request->password;
    $usuario->save();

    Session::flash('mensaje','Usuario Modificado');

    return redirect()->route('perfil');

  }

  public function desactivar_usuario($id){
    $usuario = Usuario::find($id);
    $usuario->delete();
    Session::flash('mensajedesactiva','El paciente ha sido desactivado');
    return redirect()->back();
  }

  public function activar_usuario($id){
    $usuario = Usuario::withTrashed()->where('id', $id)->restore();
    Session::flash('mensaje','El paciente ha sido activado');
    return redirect()->back();    
  }
  
  public function eliminar_usuario($id){
    $usuario = Usuario::withTrashed()->where('id', $id);
    $usuario->forceDelete();
    Session::flash('mensajeerror','El paciente ha sido activado');
    return redirect()->back();    
  }

  private $excel;
  public function __construct(Excel $excel){
    $this->excel = $excel;      
  }

  public function pacientes_export(){
    return $this->excel->download(new UsuariosExport, 'usuarios.xlsx');      
  }

  public function pacientes_pdf(){
    // Los pacientes son la tabla usuarios
    $pacientes = Usuario::withTrashed()
    ->select('usuarios.id','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno','usuarios.sexo','usuarios.tipo_sangre','usuarios.telefono','usuarios.email')->get();
    
    $pdf = PDF::loadView('pacientes.pacientes_pdf',compact('pacientes'));
    return $pdf->stream('pdf_pacientes.pdf');

  }

  // ! Medicos
  public function reporte_medicos(){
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
    
    $file = $request->file('img');
    if ($file<>"") {
      $img = $file->getClientOriginalName();
      $fecha = Carbon::now()->format('Ymd');
      $img2 = $fecha.$img;
      \Storage::disk('local')->put($img2, \File::get($file));      
    }else{
      $img2 = 'sinfoto.jpg';
    }

    $medico = new Medico();
    $medico->nombre = $request->nombre; 
    $medico->apellido_paterno = $request->apellido_paterno; 
    $medico->apellido_materno = $request->apellido_materno; 
    $medico->localidad = $request->localidad; 
    $medico->telefono = $request->telefono; 
    $medico->sexo = $request->sexo; 
    $medico->cedula = $request->cedula; 
    $medico->hora_inicio = $request->hora_inicio; 
    $medico->hora_fin = $request->hora_fin; 
    $medico->hora_entrada = $request->hora_inicio; 
    $medico->hora_salida= $request->hora_fin; 
    $medico->direccion_clinica = $request->direccion_clinica; 
    $medico->email = $request->email; 
    $medico->password = Hash::make($request->password); 
    $medico->id_especialidad = $request->id_especialidad; 
    $medico->latitud = $request->latitud; 
    $medico->longitud = $request->longitud; 
    $medico->img = $img2;
    $medico->save();
    Session::flash('mensaje','Medico creado');
    return redirect()->route('login_medico');
  }

  public function medicos_pdf(){
    $medicos = Medico::withTrashed()
    ->join('especialidades','medicos.id_especialidad','=','especialidades.id')
    ->select('medicos.*','especialidades.especialidad')
    ->get();

    $pdf = PDF::loadView('medicos.medicos_pdf',compact('medicos'));
    return $pdf->stream('pdf_medicos.pdf');    
  }

  public function medicos_export(){
    return $this->excel->download(new MedicosExport, 'Medicos.xlsx');
  }

  // ! Recuperar contraseña de medicos
  public function restaurarconmed(){
    return view('login.recuperarcontramed');
  }

  public function restaurarcmed(Request $req){
    $email  = $req['email'];
    $asunto = "Recuperación de contraseña";

    $medico = Medico::where('email', $email)->first();
    if($medico != null){
      $letras = "abcdefghijklmnopqrstuvwxyz0123456789";
      $nuevopw = substr(str_shuffle($letras),0,8);
      $medico->password = Hash::make($nuevopw);
      $medico->save();

      // Envio de email con la nueva contraseña (los datos del correo salen del .env)
      $datos = array('destinatario'=>$email, 'nuevopw'=>$nuevopw);

      Mail::send('login.contrarestaura', $datos, function($msj) use($email, $asunto){
        $msj->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        $msj->subject($asunto);
        $msj->to($email);
      });

      Session::flash('mensaje','Revise su correo electronico');
      return redirect()->route('login_medico');
    }else{
      return redirect('restaurarconmed')->with('estado', 'El correo no se encuentra en nuestros registros');
    }
  }
  

}