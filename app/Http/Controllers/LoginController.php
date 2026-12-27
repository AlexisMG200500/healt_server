<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Mail;
use Session;

class LoginController extends Controller
{
  public function pagina(){
    return view('pagina.index');      
  }

  public function vistalogin(){
    return view('login.vistalogin');      
  }

  public function principal(){
    if(session('sessionidusuario') != ''){
      return view('mensaje');
    }else{
      return redirect('/')->with('status', 'Necesitas iniciar sesion');
    }
  }

  public function valida(Request $request){
    $request->validate([
      'email'=>'email|required|email',
      'password'=>'required|min:5|alpha_num',
    ]);

    $consulta = Usuario::where('email',$request->email)->get();
    $cuantos = count($consulta);

    if($cuantos==1 and Hash::check($request->password,$consulta[0]->password)){
      // Cierra una posible sesion de medico previa para no mezclar roles
      Session::forget(['sessionmedico', 'sessiontipom', 'sessionnombre']);
      Session::put('sessionusuario',$consulta[0]->nombre . ' ' .$consulta[0]->apellido_paterno . ' ' .$consulta[0]->apellido_materno);
      Session::put('sessionnombre', $consulta[0]->nombre . ' ' .$consulta[0]->apellido_paterno . ' ' .$consulta[0]->apellido_materno);
      Session::put('sessiontipo', $consulta[0]->tipo_usuario);
      Session::put('sessionidusuario', $consulta[0]->id);

      $request->session()->put('session_id',$consulta[0]->id);
      $request->session()->put('session_correo',$consulta[0]->email);

      $sessionusuario = session('sessionusuario');

      return redirect('principal')->with('sessionusuario',$sessionusuario);
    }else{
      return redirect('vistalogin')->with('status', 'El Usuario y/o contraseñas es incorrecto');
    }
  }

  public function logout(Request $request){
    // Antes de borrar la sesion, ver si era medico para mandarlo a su login
    $eraMedico = session('sessionmedico') != '';
    Session::forget('sessionusuario');
    Session::forget('sessiontipo');
    Session::forget('sessionidusuario');
    Session::flush();
    $request->session()->regenerate();
    return redirect($eraMedico ? 'login_medico' : 'vistalogin')->with('status', 'La sesion fue cerrada correctamente');
  }

  /// Restaurar contraseña ///
  public function restaurar(){
    return view('login.recuperarcontra');
  }

  public function restaurarc(Request $req){
    $email  = $req['email'];
    $asunto = "Recuperación de contraseña";

    $res = DB::SELECT("SELECT * FROM usuarios WHERE email = ?", [$email]);
    if($res != null){
      $letras = "abcdefghijklmnopqrstuvwxyz0123456789";
      $nuevopw = substr(str_shuffle($letras),0,8);
      $passwordEncriptado = Hash::make($nuevopw);
      DB::update("UPDATE usuarios SET password = ? WHERE email = ?", [$passwordEncriptado, $email]);

      // Envio de email con la nueva contraseña (los datos del correo salen del .env)
      $datos = array('destinatario'=>$email, 'nuevopw'=>$nuevopw);

      Mail::send('login.contrarestaura', $datos, function($msj) use($email, $asunto){
        $msj->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        $msj->subject($asunto);
        $msj->to($email);
      });

      Session::flash('mensaje','Revise su correo electronico');
      return view('login.vistalogin');
    }else{
      return redirect('restaurar')->with('estado', 'El correo ingresado no se encuentra registrado');
    }
  }

}
