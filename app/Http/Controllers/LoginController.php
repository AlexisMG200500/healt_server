<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
  public function pagina(){
    return view('pagina.index');      
  }

  public function vistalogin(){
    return view('login.vistalogin');      
  }

  

}
