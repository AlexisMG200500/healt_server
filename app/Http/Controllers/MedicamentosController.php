<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicamento;
use App\Models\RecetaDetalle;
use Session;

class MedicamentosController extends Controller
{
    // Muestra el formulario de alta con la siguiente clave
    public function altamedicamento()
    {
        $consulta = Medicamento::withTrashed()->orderBy('id', 'DESC')->take(1)->get();
        $cuantos = count($consulta);

        if ($cuantos == 0) {
            $idsigue = 1;
        } else {
            $idsigue = $consulta[0]->id + 1;
        }

        return view('medicamentos.altamedicamento')
            ->with('idsigue', $idsigue);
    }

    // Guarda un medicamento nuevo
    public function guardarmedicamento(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'presentacion' => 'required|max:50',
            'precio' => 'required|numeric|min:0',
        ]);

        $medicamento = new Medicamento;
        $medicamento->id = $request->id;
        $medicamento->nombre = $request->nombre;
        $medicamento->presentacion = $request->presentacion;
        $medicamento->precio = $request->precio;
        $medicamento->save();

        Session::flash('mensaje', "El medicamento $request->nombre ha sido dado de alta correctamente.");
        return redirect()->route('reportemedicamentos');
    }

    // Lista todos los medicamentos (activos y desactivados)
    public function reportemedicamentos()
    {
        $consulta = Medicamento::withTrashed()->select('medicamentos.id', 'medicamentos.nombre', 'medicamentos.presentacion',
            'medicamentos.precio', 'medicamentos.deleted_at')
            ->orderBy('medicamentos.id')
            ->get();

        return view('medicamentos.reportemedicamentos')->with('consulta', $consulta);
    }

    public function desactivamedicamento($id)
    {
        $medicamento = Medicamento::find($id);
        $medicamento->delete();

        Session::flash('mensaje', "El medicamento ha sido desactivado correctamente.");
        return redirect()->route('reportemedicamentos');
    }

    public function activamedicamento($id)
    {
        Medicamento::withTrashed()->where('id', $id)->restore();

        Session::flash('mensaje', "El medicamento ha sido activado correctamente.");
        return redirect()->route('reportemedicamentos');
    }

    // Solo se borra si ninguna receta tiene ese medicamento
    public function borrarmedicamento($id)
    {
        $medicamento = Medicamento::withTrashed()->find($id);
        $buscamedicamento = RecetaDetalle::where('id_medicamento', $id)->get();
        $cuantos = count($buscamedicamento);

        if ($cuantos == 0) {
            $medicamento->forceDelete();
            Session::flash('mensaje', "El medicamento ha sido borrado del sistema correctamente.");
            return redirect()->route('reportemedicamentos');
        } else {
            Session::flash('mensaje2', "El medicamento no puede eliminarse del sistema porque esta en una o mas recetas.");
            return redirect()->route('reportemedicamentos');
        }
    }

    public function modificamedicamento($id)
    {
        $consulta = Medicamento::withTrashed()->select('medicamentos.id', 'medicamentos.nombre', 'medicamentos.presentacion', 'medicamentos.precio')
            ->where('id', $id)
            ->get();

        return view('medicamentos.modificamedicamento')
            ->with('consulta', $consulta[0]);
    }

    public function guardacambiosmedicamento(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'nombre' => 'required|max:100',
            'presentacion' => 'required|max:50',
            'precio' => 'required|numeric|min:0',
        ]);

        $medicamento = Medicamento::withTrashed()->find($request->id);
        $medicamento->nombre = $request->nombre;
        $medicamento->presentacion = $request->presentacion;
        $medicamento->precio = $request->precio;
        $medicamento->save();

        Session::flash('mensaje', "El medicamento $request->nombre ha sido modificado correctamente.");
        return redirect()->route('reportemedicamentos');
    }
}
