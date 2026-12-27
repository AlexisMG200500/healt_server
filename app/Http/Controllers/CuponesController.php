<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cupon;
use App\Models\Usuario;
use App\Models\Consulta;
use Session;

class CuponesController extends Controller
{
    // Muestra el formulario de alta con la siguiente clave
    public function alta_cupon()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Cupon::withTrashed()->orderBy('id', 'DESC')->take(1)->get();
        $cuantos = count($consulta);

        if ($cuantos == 0) {
            $idsigue = 1;
        } else {
            $idsigue = $consulta[0]->id + 1;
        }

        $usuarios = Usuario::where('tipo_usuario', 'paciente')->orderBy('nombre')->get();
        $consultas = Consulta::orderBy('id')->get();

        return view('cupones.alta_cupon')
            ->with('idsigue', $idsigue)
            ->with('usuarios', $usuarios)
            ->with('consultas', $consultas);
    }

    // Guarda un cupón nuevo
    public function guardar_cupon(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'codigo' => 'required|max:20|unique:cupones,codigo',
            'porcentaje' => 'required|numeric|min:1|max:100',
            'descripcion' => 'nullable|max:255',
            'fecha_vencimiento' => 'required|date',
            'id_usuario' => 'nullable|numeric',
            'id_consulta' => 'nullable|numeric',
        ]);

        $cupon = new Cupon;
        $cupon->id = $request->id;
        $cupon->codigo = $request->codigo;
        $cupon->porcentaje = $request->porcentaje;
        $cupon->descripcion = $request->descripcion;
        $cupon->fecha_vencimiento = $request->fecha_vencimiento;
        $cupon->id_usuario = $request->id_usuario;
        // El checkbox solo se envía si está marcado
        $cupon->usado = $request->has('usado');
        $cupon->id_consulta = $request->id_consulta;
        $cupon->save();

        Session::flash('mensaje', "El cupón $request->codigo ha sido dado de alta correctamente.");
        return redirect()->route('reporte_cupones');
    }

    // Lista todos los cupones (activos y desactivados) con el nombre del paciente
    public function reporte_cupones(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $buscar = $request->buscar;

        $consulta = Cupon::withTrashed()
            ->leftJoin('usuarios', 'cupones.id_usuario', '=', 'usuarios.id')
            ->select('cupones.*', 'usuarios.nombre', 'usuarios.apellido_paterno', 'usuarios.apellido_materno')
            ->where('cupones.codigo', 'like', '%' . $buscar . '%')
            ->orderBy('cupones.id')
            ->get();

        return view('cupones.reporte_cupones')
            ->with('consulta', $consulta)
            ->with('buscar', $buscar);
    }

    public function desactivar_cupon($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $cupon = Cupon::find($id);
        $cupon->delete();

        Session::flash('mensaje', "El cupón ha sido desactivado correctamente.");
        return redirect()->route('reporte_cupones');
    }

    public function activar_cupon($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        Cupon::withTrashed()->where('id', $id)->restore();

        Session::flash('mensaje', "El cupón ha sido activado correctamente.");
        return redirect()->route('reporte_cupones');
    }

    // Solo se borra si el cupón no se ha usado en una consulta
    public function borrar_cupon($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $cupon = Cupon::withTrashed()->find($id);

        if ($cupon->usado == false && $cupon->id_consulta == null) {
            $cupon->forceDelete();
            Session::flash('mensaje', "El cupón ha sido borrado del sistema correctamente.");
            return redirect()->route('reporte_cupones');
        } else {
            Session::flash('mensaje2', "El cupón no puede eliminarse del sistema porque ya fue usado en una consulta.");
            return redirect()->route('reporte_cupones');
        }
    }

    public function modificar_cupon($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Cupon::withTrashed()->where('id', $id)->get();
        $usuarios = Usuario::where('tipo_usuario', 'paciente')->orderBy('nombre')->get();
        $consultas = Consulta::orderBy('id')->get();

        return view('cupones.modificar_cupon')
            ->with('consulta', $consulta[0])
            ->with('usuarios', $usuarios)
            ->with('consultas', $consultas);
    }

    public function guardar_cambios_cupon(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id' => 'required|numeric',
            // El código no se repite, excepto el del mismo cupón que se modifica
            'codigo' => 'required|max:20|unique:cupones,codigo,' . $request->id,
            'porcentaje' => 'required|numeric|min:1|max:100',
            'descripcion' => 'nullable|max:255',
            'fecha_vencimiento' => 'required|date',
            'id_usuario' => 'nullable|numeric',
            'id_consulta' => 'nullable|numeric',
        ]);

        $cupon = Cupon::withTrashed()->find($request->id);
        $cupon->codigo = $request->codigo;
        $cupon->porcentaje = $request->porcentaje;
        $cupon->descripcion = $request->descripcion;
        $cupon->fecha_vencimiento = $request->fecha_vencimiento;
        $cupon->id_usuario = $request->id_usuario;
        $cupon->usado = $request->has('usado');
        $cupon->id_consulta = $request->id_consulta;
        $cupon->save();

        Session::flash('mensaje', "El cupón $request->codigo ha sido modificado correctamente.");
        return redirect()->route('reporte_cupones');
    }
}
