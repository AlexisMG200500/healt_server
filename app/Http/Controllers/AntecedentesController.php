<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antecedente;
use App\Models\Usuario;
use Session;

// Historial clinico del paciente (fase 9)
class AntecedentesController extends Controller
{
    // Lista los antecedentes de un paciente (activos y desactivados)
    public function antecedentes($id_paciente)
    {
        $paciente = Usuario::withTrashed()->find($id_paciente);

        $consulta = Antecedente::withTrashed()
            ->join('usuarios', 'usuarios.id', '=', 'antecedentes.id_paciente')
            ->select('antecedentes.id', 'antecedentes.tipo', 'antecedentes.descripcion', 'antecedentes.created_at', 'antecedentes.deleted_at')
            ->where('antecedentes.id_paciente', $id_paciente)
            ->orderBy('antecedentes.tipo')
            ->get();

        return view('antecedentes.reporteantecedentes')
            ->with('consulta', $consulta)
            ->with('paciente', $paciente);
    }

    // Muestra el formulario de alta
    public function altaantecedente($id_paciente)
    {
        $paciente = Usuario::withTrashed()->find($id_paciente);

        return view('antecedentes.altaantecedente')
            ->with('paciente', $paciente);
    }

    // Guarda un antecedente nuevo
    public function guardarantecedente(Request $request)
    {
        $request->validate([
            'id_paciente' => 'required|numeric',
            'tipo' => 'required|in:alergia,enfermedad crónica,cirugía,medicamento actual,otro',
            'descripcion' => 'required|max:255',
        ]);

        $antecedente = new Antecedente;
        $antecedente->id_paciente = $request->id_paciente;
        $antecedente->tipo = $request->tipo;
        $antecedente->descripcion = $request->descripcion;
        $antecedente->save();

        Session::flash('mensaje', "El antecedente ha sido dado de alta correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $request->id_paciente]);
    }

    public function desactivaantecedente($id)
    {
        $antecedente = Antecedente::find($id);
        $antecedente->delete();

        Session::flash('mensaje', "El antecedente ha sido desactivado correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $antecedente->id_paciente]);
    }

    public function activaantecedente($id)
    {
        Antecedente::withTrashed()->where('id', $id)->restore();
        $antecedente = Antecedente::find($id);

        Session::flash('mensaje', "El antecedente ha sido activado correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $antecedente->id_paciente]);
    }

    public function borrarantecedente($id)
    {
        $antecedente = Antecedente::withTrashed()->find($id);
        $id_paciente = $antecedente->id_paciente;
        $antecedente->forceDelete();

        Session::flash('mensaje2', "El antecedente ha sido borrado del sistema correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $id_paciente]);
    }

    public function modificaantecedente($id)
    {
        $consulta = Antecedente::withTrashed()->select('antecedentes.id', 'antecedentes.id_paciente', 'antecedentes.tipo', 'antecedentes.descripcion')
            ->where('id', $id)
            ->get();
        $paciente = Usuario::withTrashed()->find($consulta[0]->id_paciente);

        return view('antecedentes.modificaantecedente')
            ->with('consulta', $consulta[0])
            ->with('paciente', $paciente);
    }

    public function guardacambiosantecedente(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'tipo' => 'required|in:alergia,enfermedad crónica,cirugía,medicamento actual,otro',
            'descripcion' => 'required|max:255',
        ]);

        $antecedente = Antecedente::withTrashed()->find($request->id);
        $antecedente->tipo = $request->tipo;
        $antecedente->descripcion = $request->descripcion;
        $antecedente->save();

        Session::flash('mensaje', "El antecedente ha sido modificado correctamente.");
        return redirect()->route('antecedentes', ['id_paciente' => $antecedente->id_paciente]);
    }
}
