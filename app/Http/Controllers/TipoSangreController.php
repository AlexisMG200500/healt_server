<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoSangre;
use App\Models\Usuario;
use Session;

class TipoSangreController extends Controller
{
    // Muestra el formulario de alta con la siguiente clave
    public function altatiposangre()
    {
        $consulta = TipoSangre::withTrashed()->orderBy('id', 'DESC')->take(1)->get();
        $cuantos = count($consulta);

        if ($cuantos == 0) {
            $idsigue = 1;
        } else {
            $idsigue = $consulta[0]->id + 1;
        }

        return view('tiposangre.altatiposangre')
            ->with('idsigue', $idsigue);
    }

    // Guarda un tipo de sangre nuevo
    public function guardartiposan(Request $request)
    {
        $request->validate([
            'tipos' => 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,i,ó,ú,ü,Á,É,Í,Ó,Ú,Ü,+,-]+$/',
        ]);

        $tiposangre = new TipoSangre;
        $tiposangre->id = $request->id;
        $tiposangre->tipo = $request->tipos;
        $tiposangre->save();

        Session::flash('mensaje', "El tipo de sangre  ha sido dado de alta correctamente.");
        return redirect()->route('reportetiposan');
    }

    // Lista todos los tipos de sangre (activos y desactivados)
    public function reportetiposan()
    {
        $consulta = TipoSangre::withTrashed()->select('tipos_sangre.id', 'tipos_sangre.tipo', 'tipos_sangre.deleted_at')
            ->orderBy('tipos_sangre.id')
            ->get();

        return view('tiposangre.reportetiposan')->with('consulta', $consulta);
    }

    public function desactivatiposangre($id)
    {
        $tiposangre = TipoSangre::find($id);
        $tiposangre->delete();

        Session::flash('mensaje', "El tipo de sangre ah sido desactivado correctamete.");
        return redirect()->route('reportetiposan');
    }

    public function activatiposangre($id)
    {
        TipoSangre::withTrashed()->where('id', $id)->restore();

        Session::flash('mensaje', "El tipo de sangre ha sido activado correctamente.");
        return redirect()->route('reportetiposan');
    }

    // Solo se borra si ningún usuario (paciente) tiene ese tipo de sangre
    public function borrartiposangre($id)
    {
        $tiposangre = TipoSangre::withTrashed()->find($id);
        $buscatiposangre = Usuario::withTrashed()->where('tipo_sangre', $tiposangre->tipo)->get();
        $cuantos = count($buscatiposangre);

        if ($cuantos == 0) {
            $tiposangre->forceDelete();
            Session::flash('mensaje', "El tipo de sangre  ha sido borrado del sistema correctamente.");
            return redirect()->route('reportetiposan');
        } else {
            Session::flash('mensaje2', "El tipo de sangre no puede eliminarse del sistema porque un paciente tiene este tipo de sangre.");
            return redirect()->route('reportetiposan');
        }
    }

    public function modificatiposangre($id)
    {
        $consulta = TipoSangre::withTrashed()->select('tipos_sangre.id', 'tipos_sangre.tipo')
            ->where('id', $id)
            ->get();
        $tipos_sangre = TipoSangre::all();

        return view('tiposangre.modificatiposangre')
            ->with('consulta', $consulta[0])
            ->with('tipos_sangre', $tipos_sangre);
    }

    public function guardacambiostiposangre(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'tipos' => 'required|regex:/^[A-Z][A-Z,a-z, ,á,é,i,ó,ú,ü,Á,É,Í,Ó,Ú,Ü,+,-]+$/',
        ]);

        $tiposangre = TipoSangre::withTrashed()->find($request->id);
        $tiposangre->tipo = $request->tipos;
        $tiposangre->save();

        Session::flash('mensaje', "El tipo $request->tipos ha sido dado modificado correctamente.");
        return redirect()->route('reportetiposan');
    }
}
