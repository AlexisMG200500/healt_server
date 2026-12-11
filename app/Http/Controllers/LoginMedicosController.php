<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\Medico;
use App\Models\Especialidad;
use App\Models\Usuario;

class LoginMedicosController extends Controller
{
  public function loginmedicos(){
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
      return redirect()->route('loginmedicos');
    }else{
      Session::put('sessionmedico', $consulta[0]->nombre . ' ' .$consulta[0]->appaterno . ' ' .$consulta[0]->apmaterno);
      Session::put('sessionnombre', $consulta[0]->nombre);
      Session::put('sessiontipom', $consulta[0]->tipo);
      Session::put('sessionemail',$consulta[0]->email);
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

    $usuarios = Usuario::orderBy('apellido_paterno','asc')->get();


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

}
