<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Archivo;
use Illuminate\Support\Facades\Storage;
use Session;

// Estudios y archivos de cada consulta (fase 11)
class ArchivosController extends Controller
{
    public function archivo_guardar(Request $request){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id_consulta' => 'required|numeric',
            'archivo' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        // se guarda en storage/app/public/archivos (se ve con asset('storage/...'))
        $ruta = $request->file('archivo')->store('archivos', 'public');

        $archivo = new Archivo;
        $archivo->id_consulta = $request->id_consulta;
        $archivo->nombre = $request->file('archivo')->getClientOriginalName();
        $archivo->ruta = $ruta;
        $archivo->save();

        Session::flash('mensaje',"El archivo se subió correctamente");
        return redirect()->back();
    }

    public function archivo_borrar($id){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $archivo = Archivo::find($id);
        // primero se borra el archivo del disco y luego el registro
        Storage::disk('public')->delete($archivo->ruta);
        $archivo->delete();

        Session::flash('mensajeborrar',"El archivo ha sido borrado");
        return redirect()->back();
    }
}
