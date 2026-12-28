<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Receta;
use App\Models\Cupon;
use Session;
use PDF;

class PagosController extends Controller
{
    // Lista todos los pagos con su receta, paciente y cupón
    public function reporte_pagos()
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Pago::join('recetas', 'pagos.id_receta', '=', 'recetas.id')
            ->join('consultas', 'recetas.id_consulta', '=', 'consultas.id')
            ->join('usuarios', 'consultas.id_paciente', '=', 'usuarios.id')
            ->leftJoin('cupones', 'pagos.id_cupon', '=', 'cupones.id')
            ->select('pagos.*', 'usuarios.nombre as paciente', 'usuarios.apellido_paterno as paciente_paterno',
                'usuarios.apellido_materno as paciente_materno', 'cupones.codigo as cupon',
                'cupones.porcentaje as porcentaje')
            ->orderBy('pagos.id', 'desc')
            ->get();

        return view('pagos.reporte_pagos')->with('consulta', $consulta);
    }

    // Formulario para pagar una receta
    public function alta_pago($id_receta)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Si la receta ya está pagada no se vuelve a pagar
        $pagado = Pago::where('id_receta', $id_receta)->get();
        if (count($pagado) > 0) {
            Session::flash('mensajeerror', "La receta $id_receta ya está pagada.");
            return redirect()->route('reporte_recetas');
        }

        $receta = Receta::join('consultas', 'recetas.id_consulta', '=', 'consultas.id')
            ->join('usuarios', 'consultas.id_paciente', '=', 'usuarios.id')
            ->select('recetas.*', 'consultas.id_paciente', 'usuarios.nombre as paciente',
                'usuarios.apellido_paterno as paciente_paterno', 'usuarios.apellido_materno as paciente_materno')
            ->where('recetas.id', $id_receta)
            ->get();

        return view('pagos.alta_pago')->with('receta', $receta[0]);
    }

    // Guarda el pago y, si trae cupón, aplica el descuento (el cupón queda usado por el pago)
    public function guardar_pago(Request $request)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id_receta' => 'required|numeric|exists:recetas,id',
            'metodo' => 'required|in:efectivo,tarjeta,transferencia',
            'codigo' => 'nullable|max:20',
        ]);

        // No se puede pagar dos veces la misma receta
        $pagado = Pago::where('id_receta', $request->id_receta)->get();
        if (count($pagado) > 0) {
            Session::flash('mensajeerror', "La receta $request->id_receta ya está pagada.");
            return redirect()->route('reporte_recetas');
        }

        // Datos de la receta con el paciente de su consulta
        $receta = Receta::join('consultas', 'recetas.id_consulta', '=', 'consultas.id')
            ->select('recetas.*', 'consultas.id_paciente')
            ->where('recetas.id', $request->id_receta)
            ->get();
        $receta = $receta[0];

        $monto = $receta->total;
        $descuento = 0;
        $idcupon = null;

        // Si escribió un código de cupón se revisa que se pueda usar
        if ($request->codigo != '') {
            $cupon = Cupon::where('codigo', $request->codigo)->get();

            if (count($cupon) == 0) {
                Session::flash('mensaje2', "El cupón $request->codigo no existe.");
                return redirect()->back()->withInput();
            }
            $cupon = $cupon[0];

            // El cupón ya fue usado si ya hay un pago con ese cupón
            $usado = Pago::withTrashed()->where('id_cupon', $cupon->id)->get();
            if (count($usado) > 0) {
                Session::flash('mensaje2', "El cupón $request->codigo ya fue usado.");
                return redirect()->back()->withInput();
            }
            if ($cupon->fecha_vencimiento < date('Y-m-d')) {
                Session::flash('mensaje2', "El cupón $request->codigo ya está vencido.");
                return redirect()->back()->withInput();
            }
            // El cupón debe ser del mismo paciente o de cualquiera (sin paciente)
            if ($cupon->id_usuario != null && $cupon->id_usuario != $receta->id_paciente) {
                Session::flash('mensaje2', "El cupón $request->codigo es de otro paciente.");
                return redirect()->back()->withInput();
            }

            $descuento = round($monto * $cupon->porcentaje / 100, 2);
            $idcupon = $cupon->id;
        }

        $pago = new Pago;
        $pago->id_receta = $request->id_receta;
        $pago->id_cupon = $idcupon;
        $pago->monto = $monto;
        $pago->descuento = $descuento;
        $pago->total = $monto - $descuento;
        $pago->metodo = $request->metodo;
        $pago->fecha = date('Y-m-d H:i:s');
        // Al guardar el pago con id_cupon el cupón ya queda como usado
        $pago->save();

        Session::flash('mensaje', "El pago de la receta $request->id_receta se guardó correctamente.");
        return redirect()->route('reporte_pagos');
    }

    // Borra el pago y, si tenía cupón, este queda libre otra vez
    public function borrar_pago($id)
    {
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $pago = Pago::withTrashed()->find($id);

        // Al borrar el pago el cupón queda libre solo (ya no hay pago con ese cupón)
        $pago->forceDelete();

        Session::flash('mensaje', "El pago ha sido borrado del sistema correctamente.");
        return redirect()->route('reporte_pagos');
    }

    // Comprobante en PDF de un pago
    public function pago_pdf($id)
    {
        // Roles: solo el administrador o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        set_time_limit(300);
        $pago = Pago::join('recetas', 'pagos.id_receta', '=', 'recetas.id')
            ->join('consultas', 'recetas.id_consulta', '=', 'consultas.id')
            ->join('usuarios', 'consultas.id_paciente', '=', 'usuarios.id')
            ->join('medicos', 'consultas.id_medico', '=', 'medicos.id')
            // El nombre del médico está en su usuario (alias um)
            ->join('usuarios as um', 'medicos.id_usuario', '=', 'um.id')
            ->leftJoin('cupones', 'pagos.id_cupon', '=', 'cupones.id')
            ->select('pagos.*', 'usuarios.nombre as paciente', 'usuarios.apellido_paterno as paciente_paterno',
                'usuarios.apellido_materno as paciente_materno', 'um.nombre as medico',
                'um.apellido_paterno as medico_paterno', 'cupones.codigo as cupon',
                'cupones.porcentaje as porcentaje', 'consultas.id_paciente')
            ->where('pagos.id', $id)
            ->get();

        // Solo sus datos: el paciente solo ve sus pagos
        if (session('sessiontipo') == 'paciente' and count($pago) > 0 and $pago[0]->id_paciente != session('sessionidusuario')) {
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('principal');
        }

        $pdf = PDF::loadView('pagos.pago_pdf', compact('pago'));
        return $pdf->stream('Pago.pdf');
    }
}
