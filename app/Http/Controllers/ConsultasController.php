<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medico;
use App\Models\Especialidad;
use App\Models\Municipio;
use App\Models\Consulta;
use App\Models\Status;
use Maatwebsite\Excel\Excel;
use PDF;
use App\Exports\ConsultasExport;
use Carbon\Carbon;
use Session;


class ConsultasController extends Controller
{
    private $excel;
    public function __construct(Excel $excel){
        $this->excel = $excel;
    }

    public function consulta_alta($id_medico){
        $consulta = Medico::join('especialidades','especialidades.id','=','medicos.id_especialidad')
        ->select('medicos.*','especialidades.especialidad')->where('medicos.id','=',$id_medico)->get();
        // return $consulta;
        return view('consultas.consulta')->with('consulta',$consulta);
    }
    
    public function consulta_guardar(Request $request){
        $horarios = [
            '06:00 - 07:00',
            '07:00 - 08:00',
            '08:00 - 09:00',
            '09:00 - 10:00',
            '10:00 - 11:00',
            '11:00 - 12:00',
        ];
    
        $rangoHorario = $horarios[$request->hora_consulta]; // ej. "08:00 - 09:00"
        $horaInicio = trim(explode('-', $rangoHorario)[0]); // ej. "08:00"
        $fechaHora = Carbon::parse($request->fecha_consulta . ' ' . $horaInicio)->format('Y-m-d H:i:s');
        
        $consulta = new Consulta;
        $consulta->paciente = $request->paciente;        
        $consulta->id_medico = $request->id_medico;        
        $consulta->peso = 0;        
        $consulta->id_especialidad = $request->id_especialidad;        
        $consulta->fecha = $fechaHora;
        $consulta->id_status = (1);        
        $consulta->observaciones = $request->observaciones;        
        $consulta->save();
        Session::flash('mensaje',"La consulta ha sido registrada correctamente");
        Session::flash('notifi', "Favor de revisar tu cuenta dentro de las proximas 12 horas para verificar si tu consulta ha sido aceptada.");
        return redirect()->route('reporte_consultas');
    }

    public function reporte_consultas(){
        $consultas = Consulta::withTrashed()
        ->join('especialidades','consultas.id_especialidad','=','especialidades.id')
        ->join('medicos','consultas.id_medico','=','medicos.id')
        ->join('status','consultas.id_status','=','status.id')
        ->select('consultas.*','especialidades.especialidad','medicos.nombre','medicos.apellido_paterno',
        'medicos.apellido_materno','status.status')
        ->get();
        // return $consultas;
        return view('consultas.reporte_consultas')->with('consultas',$consultas);
    }

    public function desactivar_consulta($id){
        $consulta = Consulta::find($id);
        $consulta->delete();
        Session::flash('mensajedesactiva','La consulta ha sido desactivada');
        return redirect()->route('reporte_consultas');
    }

    public function activar_consulta($id){
        $consulta = Consulta::withTrashed()->where('id','=',$id)->restore();
        Session::flash('mensaje','La consulta se ha restaruado');
        return redirect()->route('reporte_consultas');

    }

    public function borrar_consulta($id){
        $consulta = Consulta::withTrashed()->where('id','=',$id)->forceDelete();
        Session::flash('mensajeborrar','La consulta se ha restaruado');
        return redirect()->route('reporte_consultas');
    }

    public function ver_consulta($id){
        $consulta = Consulta::withTrashed()
        ->join('medicos','consultas.id_medico','=','medicos.id')
        ->join('status','consultas.id_status','=','status.id')
        ->join('especialidades','consultas.id_especialidad','=','especialidades.id')
        ->where('consultas.id','=',$id)
        ->get();

        $status = Status::orderBy('status','asc')->get();
        return view('consultas.ver_consulta')->with('consulta',$consulta)->with('status',$status);
    }

    public function modificar_consulta($id){
        $consulta = Consulta::withTrashed()
        ->join('medicos','consultas.id_medico','=','medicos.id')
        ->join('status','consultas.id_status','=','status.id')
        ->join('especialidades','consultas.id_especialidad','=','especialidades.id')
        ->select('consultas.*','especialidades.especialidad','medicos.nombre','medicos.apellido_paterno',
        'medicos.apellido_materno','status.status')
        ->where('consultas.id','=',$id)
        ->get();

        $especialidades = Especialidad::orderBy('especialidad','asc')->get();
        $medicos = Medico::orderBy('nombre','asc')->get();
        $status = Status::orderBy('status','asc')->get();
        // return $consulta;
        return view('consultas.modificar_consulta')
        ->with('consulta',$consulta)
        ->with('especialidades',$especialidades)
        ->with('medicos',$medicos)
        ->with('status',$status);
    }

    public function consulta_modificada(Request $request){
        $consulta = Consulta::withTrashed()->find($request->id);
        $consulta->id_medico = $request->id_medico;
        $consulta->id_especialidad = $request->id_especialidad;
        $consulta->fecha = $request->fecha;
        $consulta->peso = $request->peso;
        $consulta->observaciones = $request->observaciones;
        $consulta->id_status = $request->id_status;
        $consulta->save();
        // return $request;

        Session::flash('mensajemodifica',"La consulta ha sido modificada correctamente");
        return redirect()->route('reporte_consultas');
    }

    public function consultas_pdf(){
        $pdfconsulta = Consulta::withTrashed()
        ->join('especialidades','consultas.id_especialidad','=','especialidades.id')
        ->join('medicos','consultas.id_medico','=','medicos.id')
        ->join('status','consultas.id_status','=','status.id')
        ->select('consultas.*','especialidades.especialidad','medicos.nombre','medicos.apellido_paterno',
        'medicos.apellido_materno','status.status')
        ->get();

        $pdf = PDF::loadView('consultas.consultas_pdf',compact('pdfconsulta'));
        return $pdf->stream('pdf_consultas.pdf');
    }

    public function consultas_export(){
        return $this->excel->download(new ConsultasExport, 'Consultas.xlsx');
    }

}
