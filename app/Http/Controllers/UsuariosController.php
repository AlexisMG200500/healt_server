<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Municipio;
use App\Models\TipoSangre;
use App\Models\Antecedente;
use App\Models\Consulta;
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
        // Lista de tipos de sangre para el select
        $tipos_sangre = TipoSangre::orderBy('id')->get();

        // return $idesigue;
        return view('login.registro')
            ->with('idesigue',$idesigue)
            ->with('municipios',$municipios)
            ->with('tipos_sangre',$tipos_sangre);
    }

    public function guarda_usuarios(Request $request){
        $request->validate([
            'nombre'=>'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü]+$/',
            'apellido_paterno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'apellido_materno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'email'=> 'required|email|unique:usuarios,email', // el correo no se puede repetir
            'fecha_nacimiento'=> 'required', // con esta fecha se calcula la edad
            'telefono'=> 'required|regex:/^[0-9]{10}$/',
            'id_tipo_sangre'=>'required',
            'password'=>'required',
            'id_municipio'=>'required',
            'direccion'=>'required' // domicilio elegido en el mapa
        ]);

        $usuarios = new Usuario;
        $usuarios->nombre = $request->nombre;
        $usuarios->apellido_paterno = $request->apellido_paterno;
        $usuarios->apellido_materno = $request->apellido_materno;
        $usuarios->fecha_nacimiento = $request->fecha_nacimiento;
        $usuarios->sexo = $request->sexo;
        $usuarios->telefono = $request->telefono;
        $usuarios->id_tipo_sangre = $request->id_tipo_sangre;
        $usuarios->email = $request->email;
        $usuarios->password = Hash::make($request->password);
        $usuarios->id_municipio = $request->id_municipio;
        // Domicilio del mapa de Google
        $usuarios->direccion = $request->direccion;
        $usuarios->latitud = $request->latitud;
        $usuarios->longitud = $request->longitud;
        $usuarios->tipo_usuario = 'paciente'; // el registro es para pacientes
        $usuarios->save();

        Session::flash('mensaje','Usuario creado');

        return view('login.vista_login');
    }

    //// CRUD PACIENTES (los pacientes son la tabla usuarios) ////

    public function consulta_usuarios(Request $request){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $crit = $request['criterio'];
        // La edad se calcula con la fecha de nacimiento y el tipo de sangre sale de la tabla tipos_sangre
        $res = DB::SELECT("SELECT usu.id, usu.nombre, usu.apellido_paterno, usu.apellido_materno,
        TIMESTAMPDIFF(YEAR, usu.fecha_nacimiento, CURDATE()) AS edad, usu.sexo,
        ts.tipo AS tipo_sangre, usu.telefono, usu.deleted_at, usu.email, usu.direccion FROM usuarios AS usu
        LEFT JOIN tipos_sangre AS ts ON ts.id = usu.id_tipo_sangre
        WHERE usu.tipo_usuario = 'paciente'
        AND (nombre LIKE ? OR apellido_paterno LIKE ? OR apellido_materno LIKE ?)
        ORDER BY apellido_paterno", ['%'.$crit.'%', '%'.$crit.'%', '%'.$crit.'%']);

        // return $res;
        return view('pacientes/reporte_pacientes',['res'=>$res, 'crit'=>$crit]);
    }

    public function desactivar_paciente($idusuario){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $usuarios = Usuario::find($idusuario);
        $usuarios->delete();
        Session::flash('mensajedesactiva', "El paciente ha sido desactivado correctamente.");
        return redirect()->back();
    }

    public function activar_paciente($idusuario){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $usuarios = Usuario::withTrashed()->where('id',$idusuario)->restore();
        Session::flash('mensaje', "El paciente ha sido activado correctamente.");
        return redirect()->back();
    }

    public function borrar_paciente($idusuario){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Si el paciente tiene consultas no se puede borrar
        if(Consulta::withTrashed()->where('id_paciente',$idusuario)->count() > 0){
            Session::flash('mensajeerror', "No se puede borrar el paciente porque tiene consultas registradas.");
            return redirect()->back();
        }
        // Primero se borra su historial clinico (antecedentes) para que no falle la llave foranea
        Antecedente::withTrashed()->where('id_paciente',$idusuario)->forceDelete();
        $usuarios = Usuario::withTrashed()->find($idusuario)->forceDelete();
        Session::flash('mensajeerror', "El paciente  ha sido borrado del sistema correctamente.");
        return redirect()->back();
    }

    // Alta dentro del sistema //
    public function alta_pacientes(){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Usuario::orderBy('id','DESC')
            ->take(1)->get();

        $cuantos = count($consulta);
        if ($cuantos==0) {
            $idesigue = 1;
        } else {
            $idesigue = $consulta[0]->id + 1;
        }

        $municipios = Municipio::orderBy('municipio')->get();
        // Lista de tipos de sangre para el select
        $tipos_sangre = TipoSangre::orderBy('id')->get();
        // return $idesigue;
        return view('pacientes/alta_pacientes')
            ->with('idesigue',$idesigue)
            ->with('municipios',$municipios)
            ->with('tipos_sangre',$tipos_sangre);
    }

    public function guardar_pacientes(Request $request){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'nombre'=>'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü]+$/',
            'apellido_paterno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'apellido_materno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'email'=> 'required|email|unique:usuarios,email', // el correo no se puede repetir
            'fecha_nacimiento'=> 'required', // con esta fecha se calcula la edad
            'telefono'=> 'required|regex:/^[0-9]{10}$/',
            'id_tipo_sangre'=>'required',
            'password'=>'required',
            'id_municipio'=>'required',
            'direccion'=>'required' // domicilio elegido en el mapa
        ]);

        $usuarios = new Usuario;
        $usuarios->nombre = $request->nombre;
        $usuarios->apellido_paterno = $request->apellido_paterno;
        $usuarios->apellido_materno = $request->apellido_materno;
        $usuarios->fecha_nacimiento = $request->fecha_nacimiento;
        $usuarios->sexo = $request->sexo;
        $usuarios->telefono = $request->telefono;
        $usuarios->id_tipo_sangre = $request->id_tipo_sangre;
        $usuarios->email = $request->email;
        $usuarios->password = Hash::make($request->password);
        $usuarios->id_municipio = $request->id_municipio;
        // Domicilio del mapa de Google
        $usuarios->direccion = $request->direccion;
        $usuarios->latitud = $request->latitud;
        $usuarios->longitud = $request->longitud;
        $usuarios->tipo_usuario = 'paciente'; // alta de pacientes
        $usuarios->save();

        Session::flash('mensaje','Usuario creado');

        return redirect('consulta_usuarios');
    }

    public function modificar_paciente($idusuario){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Usuario::withTrashed()
        ->join('municipios','usuarios.id_municipio', '=', 'municipios.id')
        ->select('usuarios.id','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno', 'municipios.municipio as m',
        'usuarios.fecha_nacimiento','usuarios.telefono','usuarios.sexo','usuarios.email','usuarios.password','usuarios.id_tipo_sangre', 'usuarios.id_municipio',
        'usuarios.direccion','usuarios.latitud','usuarios.longitud')
        ->where('usuarios.id',$idusuario)
        ->get();

        $municipios = Municipio::all();
        // Lista de tipos de sangre para el select
        $tipos_sangre = TipoSangre::orderBy('id')->get();

        return view('pacientes/modificar_paciente')
        ->with('consulta',$consulta[0])
        ->with('municipios',$municipios)
        ->with('tipos_sangre',$tipos_sangre);
    }

    public function guardar_cambios_paciente(Request $request){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'nombre'=>'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü]+$/',
            'apellido_paterno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'apellido_materno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'email'=> 'required|email|unique:usuarios,email,'.$request->id, // puede guardar su mismo correo
            'fecha_nacimiento'=> 'required', // con esta fecha se calcula la edad
            'telefono'=> 'required|regex:/^[0-9]{10}$/',
            'id_tipo_sangre'=>'required',
            'password'=>'required',
            'id_municipio'=>'required',
            'direccion'=>'nullable' // domicilio elegido en el mapa
        ]);

        $usuarios = Usuario::withTrashed()->find($request->id);
        $usuarios->nombre = $request->nombre;
        $usuarios->apellido_paterno = $request->apellido_paterno;
        $usuarios->apellido_materno = $request->apellido_materno;
        $usuarios->fecha_nacimiento = $request->fecha_nacimiento;
        $usuarios->sexo = $request->sexo;
        $usuarios->telefono = $request->telefono;
        $usuarios->id_tipo_sangre = $request->id_tipo_sangre;
        $usuarios->email = $request->email;
        // Solo se encripta si escribieron una contraseña nueva
        // (si no la cambiaron, llega la misma ya encriptada y se deja igual)
        if($request->password != $usuarios->password){
            $usuarios->password = Hash::make($request->password);
        }
        $usuarios->id_municipio = $request->id_municipio;
        // Domicilio del mapa de Google
        $usuarios->direccion = $request->direccion;
        $usuarios->latitud = $request->latitud;
        $usuarios->longitud = $request->longitud;
        // No se cambia el tipo_usuario al modificar
        $usuarios->save();

        Session::flash('mensaje','Usuario modificado');

        return redirect('consulta_usuarios');
    }

    //// MI PERFIL (paciente y administrador) ////

    public function mi_perfil(){
        // El medico tiene su propio perfil
        if(session('sessiontipo') == 'medico'){
            return redirect('perfil');
        }
        // Roles: solo el paciente o el administrador
        if(!in_array(session('sessiontipo'), ['paciente','administrador'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Solo sus datos: se busca con el id de la sesion
        $usuario = Usuario::find(session('sessionidusuario'));
        $municipios = Municipio::orderBy('municipio')->get();
        // Lista de tipos de sangre para el select
        $tipos_sangre = TipoSangre::orderBy('id')->get();

        return view('perfil/mi_perfil')
            ->with('usuario',$usuario)
            ->with('municipios',$municipios)
            ->with('tipos_sangre',$tipos_sangre);
    }

    public function guardar_mi_perfil(Request $request){
        // Roles: solo el paciente o el administrador
        if(!in_array(session('sessiontipo'), ['paciente','administrador'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Solo sus datos: siempre el id de la sesion (nunca el del formulario)
        $idusuario = session('sessionidusuario');

        $request->validate([
            'nombre'=>'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü]+$/',
            'apellido_paterno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'apellido_materno'=> 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,í,ó,ú,ü,ñ]+$/',
            'email'=> 'required|email|unique:usuarios,email,'.$idusuario, // puede guardar su mismo correo
            'fecha_nacimiento'=> 'required', // con esta fecha se calcula la edad
            'telefono'=> 'required|regex:/^[0-9]{10}$/',
            'id_tipo_sangre'=>'required',
            'id_municipio'=>'required',
            'direccion'=>'nullable' // domicilio elegido en el mapa
        ]);

        $usuarios = Usuario::find($idusuario);
        $usuarios->nombre = $request->nombre;
        $usuarios->apellido_paterno = $request->apellido_paterno;
        $usuarios->apellido_materno = $request->apellido_materno;
        $usuarios->fecha_nacimiento = $request->fecha_nacimiento;
        $usuarios->sexo = $request->sexo;
        $usuarios->telefono = $request->telefono;
        $usuarios->id_tipo_sangre = $request->id_tipo_sangre;
        $usuarios->email = $request->email;
        // La contraseña solo cambia si escribieron una nueva
        if($request->password != ''){
            $usuarios->password = Hash::make($request->password);
        }
        $usuarios->id_municipio = $request->id_municipio;
        // Domicilio del mapa de Google
        $usuarios->direccion = $request->direccion;
        $usuarios->latitud = $request->latitud;
        $usuarios->longitud = $request->longitud;
        // No se cambia el tipo_usuario
        $usuarios->save();

        // Se actualiza el nombre que se ve arriba en el menu
        Session::put('sessionusuario', $usuarios->nombre . ' ' . $usuarios->apellido_paterno . ' ' . $usuarios->apellido_materno);
        Session::put('sessionnombre', $usuarios->nombre . ' ' . $usuarios->apellido_paterno . ' ' . $usuarios->apellido_materno);

        Session::flash('mensaje','Tus datos se guardaron correctamente');

        return redirect('mi_perfil');
    }
}
