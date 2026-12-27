<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Municipio;
use Illuminate\Support\Facades\Hash;
use Session;

class UsuariosController extends Controller
{
    public function alta_usuarios(){
        $consulta = Usuario::orderBy('id','DESC')
            ->take(1)->get();

        $cuantos = count($consulta);
        if ($cuantos==0) {
            $idesigue = 1;
        } else {
            $idesigue = $consulta[0]->id + 1;
        }

        $municipios = Municipio::orderBy('municipio')->get();

        // return $idesigue;
        return view('login.registro')
            ->with('idesigue',$idesigue)
            ->with('municipios',$municipios);
    }

    public function guarda_usuarios(Request $request){
        $request->validate([
            'nombre'=>'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü]+$/',
            'apellido_paterno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'apellido_materno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'email'=> 'required|email',
            'edad'=> 'required',
            'telefono'=> 'required|regex:/^[0-9]{10}$/',
            'tipo_sangre'=>'required',
            'password'=>'required',
            'id_municipio'=>'required'
        ]);

        $usuarios = new Usuario;
        $usuarios->nombre = $request->nombre;
        $usuarios->apellido_paterno = $request->apellido_paterno;
        $usuarios->apellido_materno = $request->apellido_materno;
        $usuarios->fecha_nacimiento = $request->fecha_nacimiento;
        $usuarios->edad = $request->edad;
        $usuarios->sexo = $request->sexo;
        $usuarios->telefono = $request->telefono;
        $usuarios->tipo_sangre = $request->tipo_sangre;
        $usuarios->email = $request->email;
        $usuarios->password = Hash::make($request->password);
        $usuarios->id_municipio = $request->id_municipio;
        $usuarios->tipo_usuario = 'administrador'; // por ahora todos son administradores
        $usuarios->save();

        Session::flash('mensaje','Usuario creado');

        return view('login.vistalogin');
    }
}
