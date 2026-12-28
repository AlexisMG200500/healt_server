<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receta;
use App\Models\RecetaDetalle;
use App\Models\Consulta;
use App\Models\Medicamento;
use App\Models\Pago;
use Session;
use PDF;
use Maatwebsite\Excel\Excel;
use App\Exports\RecetasExport;

class RecetasController extends Controller
{
    private $excel;
    public function __construct(Excel $excel){
        $this->excel = $excel;
    }

    // Formulario para dar de alta una receta
    public function vista_receta(){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Buscamos la ultima receta para mostrar el numero que sigue
        $consulta = Receta::withTrashed()->orderBy('id','DESC')->take(1)->get();

        $cuantos = count($consulta);
        if ($cuantos==0) {
            $idesigue = 1;
        } else {
            $idesigue = $consulta[0]->id + 1;
        }

        // Lista de consultas con su paciente, medico y status (la receta sale de una consulta)
        $consultas = Consulta::join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // El nombre del medico esta en su usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        ->join('status','consultas.id_status','=','status.id')
        ->select('consultas.*','usuarios.nombre as paciente','usuarios.apellido_paterno as paciente_paterno',
        'um.nombre as medico','um.apellido_paterno as medico_paterno',
        'medicos.precio_consulta as precio_consulta','status.status as status')
        ->orderBy('consultas.id','desc');
        // el medico solo hace recetas de sus consultas
        if(session('sessiontipo') == 'medico'){
            $consultas = $consultas->where('consultas.id_medico','=',session('sessionidmedico'));
        }
        $consultas = $consultas->get();

        // Catalogo de medicamentos activos para los select
        $medicamentos = Medicamento::orderBy('nombre','asc')->get();

        return view('recetas.alta_recetas')
        ->with('idreceta',$idesigue)
        ->with('consultas',$consultas)
        ->with('medicamentos',$medicamentos);
    }

    // Guarda la receta y despues sus medicamentos (detalles)
    public function guardar_receta(Request $request)
    {
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'consulta'=>'required',
            'txtfecha'=>'required',
            'indicaciones'=>'required',
            'costo_consulta'=>'required|numeric',
            'costo_adicional'=>'nullable|numeric',
            'medicamento.0'=>'required',
            'cantidad.0'=>'required|integer|min:1',
            'dosis.0'=>'required',
            'periodo.0'=>'required',
        ],[
            'medicamento.0.required'=>'Agrega por lo menos un medicamento en la primera fila.',
            'cantidad.0.required'=>'Escribe la cantidad del primer medicamento.',
            'dosis.0.required'=>'Escribe la dosis del primer medicamento.',
            'periodo.0.required'=>'Escribe el periodo del primer medicamento.',
        ]);

        // Si viene vacio guardamos 0
        $costoconsulta = $request->costo_consulta;
        $costoadicional = $request->costo_adicional ?? 0;

        // 1. Guardamos la receta (el total se actualiza al final)
        $recetas = new Receta;
        $recetas->id_consulta = $request->consulta;
        $recetas->fecha = $request->txtfecha;
        $recetas->indicaciones = $request->indicaciones;
        $recetas->costo_consulta = $costoconsulta;
        $recetas->costo_adicional = $costoadicional;
        $recetas->total = 0;
        $recetas->save();

        // 2. Guardamos cada fila de medicamento (las filas vacias se ignoran)
        $totalmedicamentos = 0;
        $medicamentos = $request->medicamento ?? [];
        foreach ($medicamentos as $i => $idmedicamento) {
            if ($idmedicamento == '') {
                continue;
            }
            // El precio se toma del catalogo de medicamentos
            $medicamento = Medicamento::withTrashed()->find($idmedicamento);
            $cantidad = $request->cantidad[$i] ?? 1;
            if ($cantidad == '' || $cantidad < 1) {
                $cantidad = 1;
            }

            $detalle = new RecetaDetalle;
            $detalle->id_receta = $recetas->id;
            $detalle->id_medicamento = $idmedicamento;
            $detalle->cantidad = $cantidad;
            $detalle->dosis = $request->dosis[$i] ?? '';
            $detalle->periodo = $request->periodo[$i] ?? '';
            $detalle->precio = $medicamento->precio;
            $detalle->save();

            $totalmedicamentos = $totalmedicamentos + ($cantidad * $medicamento->precio);
        }

        // 3. Total = consulta + adicional + medicamentos
        $recetas->total = $costoconsulta + $costoadicional + $totalmedicamentos;
        $recetas->save();

        Session::flash('mensaje', "La receta ha sido creada correctamente.");
        return redirect()->route('reporte_recetas');
    }

    // Reporte de todas las recetas
    public function reporte_recetas()
    {
        // Roles: solo el administrador o el medico o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','medico','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Receta::join('consultas','recetas.id_consulta','=','consultas.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // El nombre del medico esta en su usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        // Si la receta tiene pago, id_pago trae su clave (si no, viene null)
        ->leftJoin('pagos','pagos.id_receta','=','recetas.id')
        ->select('recetas.*','usuarios.nombre as paciente','usuarios.apellido_paterno as paciente_paterno',
        'um.nombre as medico','um.apellido_paterno as medico_paterno','pagos.id as id_pago')
        ->orderBy('recetas.id','desc');
        // Solo sus datos: el paciente ve sus recetas y el medico las de sus consultas
        if(session('sessiontipo') == 'paciente'){
            $consulta = $consulta->where('consultas.id_paciente','=',session('sessionidusuario'));
        }
        if(session('sessiontipo') == 'medico'){
            $consulta = $consulta->where('consultas.id_medico','=',session('sessionidmedico'));
        }
        $consulta = $consulta->get();
        return view('recetas.reporte_recetas')
        ->with('consulta',$consulta);
    }

    // Borra la receta definitivamente (sus medicamentos se borran en cascada)
    public function borrar_receta($idreceta){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // Si la receta ya tiene un pago no se puede borrar
        $pagos = Pago::withTrashed()->where('id_receta', $idreceta)->get();
        if (count($pagos) > 0) {
            Session::flash('mensajeerror', "La receta no puede eliminarse porque ya fue pagada. Borra primero su pago.");
            return redirect()->route('reporte_recetas');
        }
        Receta::withTrashed()->find($idreceta)->forceDelete();
        Session::flash('mensaje', "La receta se elimino correctamente del sistema.");
        return redirect()->route('reporte_recetas');
    }

    // PDF con todas las recetas
    public function recetas_pdf(){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        set_time_limit(300);
        $pdfrecetas = Receta::join('consultas','recetas.id_consulta','=','consultas.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // El nombre del medico esta en su usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        ->select('recetas.*','usuarios.nombre as paciente','usuarios.apellido_paterno as paciente_paterno',
        'um.nombre as medico','um.apellido_paterno as medico_paterno')
        ->get();

        $pdf = PDF::loadView('recetas.recetas_pdf', compact('pdfrecetas'));
        return $pdf->stream('pdf_recetas.pdf');
    }

    // Excel con todas las recetas
    public function recetas_export(){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        return $this->excel->download(new RecetasExport, 'Recetas.xlsx');
    }

    // ---------------------------------IMPRIMIR RECETA CON ID---------------------------------
    public function receta_pdf($idreceta)
    {
        // Roles: solo el administrador o el medico o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','medico','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        set_time_limit(300);
        $receta = Receta::join('consultas','recetas.id_consulta','=','consultas.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // El nombre del medico esta en su usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        ->select('recetas.*','usuarios.nombre as paciente','usuarios.apellido_paterno as paciente_paterno',
        'usuarios.apellido_materno as paciente_materno','um.nombre as medico',
        'um.apellido_paterno as medico_paterno','um.apellido_materno as medico_materno',
        'consultas.id_paciente','consultas.id_medico')
        ->where('recetas.id','=',$idreceta)
        ->get();

        // Solo sus datos: el paciente solo sus recetas y el medico las de sus consultas
        if(session('sessiontipo') == 'paciente' and count($receta) > 0 and $receta[0]->id_paciente != session('sessionidusuario')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('reporte_recetas');
        }
        if(session('sessiontipo') == 'medico' and count($receta) > 0 and $receta[0]->id_medico != session('sessionidmedico')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('reporte_recetas');
        }

        // Medicamentos de la receta
        $detalles = RecetaDetalle::join('medicamentos','receta_detalles.id_medicamento','=','medicamentos.id')
        ->select('receta_detalles.*','medicamentos.nombre as medicamento','medicamentos.presentacion as presentacion')
        ->where('receta_detalles.id_receta','=',$idreceta)
        ->get();

        $pdfunic = PDF::loadView('recetas.receta', compact('receta','detalles'));
        return $pdfunic->stream('Receta.pdf');
    }
}
