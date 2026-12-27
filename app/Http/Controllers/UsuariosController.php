<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Municipio;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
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

    //// CRUD PACIENTES (los pacientes son la tabla usuarios) ////

    public function consulta_usuarios(Request $request){
        $crit = $request['criterio'];
        $res = DB::SELECT("SELECT usu.id, usu.nombre, usu.apellido_paterno, usu.apellido_materno, usu.edad, usu.sexo,
        usu.tipo_sangre, usu.telefono, usu.deleted_at, usu.email FROM usuarios AS usu
        WHERE (nombre LIKE ? OR apellido_paterno LIKE ? OR apellido_materno LIKE ?)
        ORDER BY apellido_paterno", ['%'.$crit.'%', '%'.$crit.'%', '%'.$crit.'%']);

        // return $res;
        return view('pacientes/reportepacientes',['res'=>$res, 'crit'=>$crit]);
    }

    public function desactivausuario($idusuario){
        $usuarios = Usuario::find($idusuario);
        $usuarios->delete();
        Session::flash('mensajedesactiva', "El paciente ha sido desactivado correctamente.");
        return redirect()->back();
    }

    public function activausuario($idusuario){
        $usuarios = Usuario::withTrashed()->where('id',$idusuario)->restore();
        Session::flash('mensaje', "El paciente ha sido activado correctamente.");
        return redirect()->back();
    }

    public function borrarusuario($idusuario){
        $usuarios = Usuario::withTrashed()->find($idusuario)->forceDelete();
        Session::flash('mensajeerror', "El paciente  ha sido borrado del sistema correctamente.");
        return redirect()->back();
    }

    // Alta dentro del sistema //
    public function altausuarios(){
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
        return view('pacientes/altapacientes')
            ->with('idesigue',$idesigue)
            ->with('municipios',$municipios);
    }

    public function guardarusuarios(Request $request){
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

        return redirect('consulta_usuarios');
    }

    public function modificausuarios($idusuario){
        $consulta = Usuario::withTrashed()
        ->join('municipios','usuarios.id_municipio', '=', 'municipios.id')
        ->select('usuarios.id','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno','usuarios.edad', 'municipios.municipio as m',
        'usuarios.fecha_nacimiento','usuarios.telefono','usuarios.sexo','usuarios.email','usuarios.password','usuarios.tipo_sangre', 'usuarios.id_municipio')
        ->where('usuarios.id',$idusuario)
        ->get();

        $municipios = Municipio::all();

        return view('pacientes/modificapacientes')
        ->with('consulta',$consulta[0])
        ->with('municipios',$municipios);
    }

    public function guardarcambios(Request $request){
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

        $usuarios = Usuario::withTrashed()->find($request->id);
        $usuarios->nombre = $request->nombre;
        $usuarios->apellido_paterno = $request->apellido_paterno;
        $usuarios->apellido_materno = $request->apellido_materno;
        $usuarios->fecha_nacimiento = $request->fecha_nacimiento;
        $usuarios->edad = $request->edad;
        $usuarios->sexo = $request->sexo;
        $usuarios->telefono = $request->telefono;
        $usuarios->tipo_sangre = $request->tipo_sangre;
        $usuarios->email = $request->email;
        // Solo se encripta si escribieron una contraseña nueva
        // (si no la cambiaron, llega la misma ya encriptada y se deja igual)
        if($request->password != $usuarios->password){
            $usuarios->password = Hash::make($request->password);
        }
        $usuarios->id_municipio = $request->id_municipio;
        $usuarios->tipo_usuario = 'administrador'; // por ahora todos son administradores
        $usuarios->save();

        Session::flash('mensaje','Usuario modificado');

        return redirect('consulta_usuarios');
    }
}
