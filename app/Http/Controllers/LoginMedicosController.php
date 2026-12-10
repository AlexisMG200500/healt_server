<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\Medico;
use App\Models\Especialidad;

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
      // return $consulta;
      return redirect('perfil');
    }
    

  }
  
  public function perfil(){
    $sessionmedico = session('sessionmedico');
    $sessionnombre = session('sessionnombre');
    $sessiontipom = session('sessiontipom');
    return view ("medicos/perfil");
  }

}
