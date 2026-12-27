<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receta;
use App\Models\Paciente;
use App\Models\Medico;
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
    public function vistareceta(){
        // Buscamos la ultima receta para mostrar el numero que sigue
        $consulta = Receta::withTrashed()->orderBy('id','DESC')->take(1)->get();

        $cuantos = count($consulta);
        if ($cuantos==0) {
            $idesigue = 1;
        } else {
            $idesigue = $consulta[0]->id + 1;
        }

        // Listas para los select de paciente y medico (en el viejo eran texto libre)
        $pacientes = Paciente::orderBy('nombre','asc')->get();
        $medicos = Medico::orderBy('nombre','asc')->get();

        return view('recetas.altarecetas')
        ->with('idreceta',$idesigue)
        ->with('pacientes',$pacientes)
        ->with('medicos',$medicos);
    }

    // Guarda la receta en la base de datos
    public function guardar_receta(Request $request)
    {
        $request->validate([
            'paciente'=>'required',
            'medico'=>'required',
            'txtfecha'=>'required',
            'tipom'=>'required',
            'medicamento'=>'required',
            'informacion' => 'required',
            'dosis' => 'required',
            'periodo' => 'required',
            'observaciones' => 'required',
            'totalSum' => 'required',
        ]);
        $recetas = new Receta;
        $recetas->fecha = $request->txtfecha;
        $recetas->id_paciente = $request->paciente;
        $recetas->id_medico = $request->medico;
        $recetas->tipo_medicamento = $request->tipom;
        $recetas->medicamento = $request->medicamento;
        $recetas->informacion = $request->informacion;
        $recetas->dosis = $request->dosis;
        $recetas->periodo = $request->periodo;
        $recetas->observacion = $request->observaciones;
        $recetas->preciocon = $request->totalSum;
        // Si vienen vacios guardamos 0 (las columnas no aceptan null)
        $recetas->costoadicional = $request->ingreso1 ?? 0;
        $recetas->preciomed = $request->ingreso2 ?? 0;
        $recetas->totalpagar = $request->resultado ?? 0;
        $recetas->save();
        Session::flash('mensaje', "La receta ha sido creada correctamente.");
        return redirect()->route('reporte_recetas');
    }

    // Reporte de todas las recetas
    public function reporte_recetas()
    {
        $consulta = Receta::join('pacientes','recetas.id_paciente','=','pacientes.id')
        ->join('medicos','recetas.id_medico','=','medicos.id')
        ->select('recetas.*','pacientes.nombre as paciente','pacientes.apellido_paterno as paciente_paterno',
        'medicos.nombre as medico','medicos.apellido_paterno as medico_paterno')
        ->orderBy('recetas.id','desc')
        ->get();
        return view('recetas.reporterecetas')
        ->with('consulta',$consulta);
    }

    // Borra la receta definitivamente
    public function borrarreceta($idreceta){
        Receta::withTrashed()->find($idreceta)->forceDelete();
        Session::flash('mensaje', "La receta se elimino correctamente del sistema.");
        return redirect()->route('reporte_recetas');
    }

    // PDF con todas las recetas
    public function getPdfRecetas(){
        set_time_limit(300);
        $pdfrecetas = Receta::join('pacientes','recetas.id_paciente','=','pacientes.id')
        ->join('medicos','recetas.id_medico','=','medicos.id')
        ->select('recetas.*','pacientes.nombre as paciente','pacientes.apellido_paterno as paciente_paterno',
        'medicos.nombre as medico','medicos.apellido_paterno as medico_paterno')
        ->get();

        $pdf = PDF::loadView('recetas.recetas_pdf', compact('pdfrecetas'));
        return $pdf->stream('pdf_recetas.pdf');
    }

    // Excel con todas las recetas
    public function exportrecetas(){
        return $this->excel->download(new RecetasExport, 'Recetas.xlsx');
    }

    // ---------------------------------IMPRIMIR RECETA CON ID---------------------------------
    public function unicareceta($idreceta)
    {
        set_time_limit(300);
        $receta = Receta::join('pacientes','recetas.id_paciente','=','pacientes.id')
        ->join('medicos','recetas.id_medico','=','medicos.id')
        ->select('recetas.*','pacientes.nombre as paciente','pacientes.apellido_paterno as paciente_paterno',
        'pacientes.apellido_materno as paciente_materno','medicos.nombre as medico',
        'medicos.apellido_paterno as medico_paterno','medicos.apellido_materno as medico_materno')
        ->where('recetas.id','=',$idreceta)
        ->get();

        $pdfunic = PDF::loadView('recetas.receta', compact('receta'));
        return $pdfunic->stream('Receta.pdf');
    }
}
