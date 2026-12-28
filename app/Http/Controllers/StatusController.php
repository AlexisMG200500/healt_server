<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Status;
use App\Models\Consulta;
use Session;

class StatusController extends Controller
{
    // Lista todos los estatus (activos y desactivados) con cuántas consultas tienen cada uno
    public function reporte_status()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Status::withTrashed()->select('status.id', 'status.status', 'status.deleted_at')
            ->orderBy('status.id')
            ->get();

        // Cuántas consultas tiene cada estatus
        foreach ($consulta as $c) {
            $c->total_consultas = Consulta::withTrashed()->where('id_status', $c->id)->count();
        }

        return view('status.reporte_status')->with('consulta', $consulta);
    }

    // Muestra el formulario de alta con la siguiente clave
    public function alta_status()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Status::withTrashed()->orderBy('id', 'DESC')->take(1)->get();
        $cuantos = count($consulta);

        if ($cuantos == 0) {
            $idsigue = 1;
        } else {
            $idsigue = $consulta[0]->id + 1;
        }

        return view('status.alta_status')
            ->with('idsigue', $idsigue);
    }

    // Guarda un estatus nuevo
    public function guardar_status(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'status' => 'required|max:30|unique:status,status',
        ]);

        $status = new Status;
        $status->status = $request->status;
        $status->save();

        Session::flash('mensaje', "El estatus $request->status ha sido dado de alta correctamente.");
        return redirect()->route('reporte_status');
    }

    public function modificar_status($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Status::withTrashed()->select('status.id', 'status.status')
            ->where('id', $id)
            ->get();

        return view('status.modificar_status')
            ->with('consulta', $consulta[0]);
    }

    public function guardar_cambios_status(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // unique ignora su propia clave para que pueda guardar el mismo nombre
        $request->validate([
            'id' => 'required|numeric',
            'status' => 'required|max:30|unique:status,status,' . $request->id,
        ]);

        $status = Status::withTrashed()->find($request->id);
        $status->status = $request->status;
        $status->save();

        Session::flash('mensaje', "El estatus $request->status ha sido modificado correctamente.");
        return redirect()->route('reporte_status');
    }

    public function desactivar_status($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $status = Status::find($id);
        $status->delete();

        Session::flash('mensaje', "El estatus ha sido desactivado correctamente.");
        return redirect()->route('reporte_status');
    }

    public function activar_status($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        Status::withTrashed()->where('id', $id)->restore();

        Session::flash('mensaje', "El estatus ha sido activado correctamente.");
        return redirect()->route('reporte_status');
    }

    // Solo se borra si ninguna consulta tiene ese estatus
    public function borrar_status($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $status = Status::withTrashed()->find($id);
        $cuantos = Consulta::withTrashed()->where('id_status', $id)->count();

        if ($cuantos > 0) {
            Session::flash('mensajeerror', 'No se puede borrar el estatus porque hay consultas con ese estatus.');
            return redirect()->back();
        }

        $status->forceDelete();
        Session::flash('mensaje', "El estatus ha sido borrado del sistema correctamente.");
        return redirect()->route('reporte_status');
    }
}
