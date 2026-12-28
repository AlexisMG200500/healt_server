<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medico;
use App\Models\Especialidad;
use App\Models\Municipio;
use App\Models\Consulta;
use App\Models\Status;
use App\Models\Usuario;
use App\Models\HorarioMedico;
use App\Models\Archivo;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Mail;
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

    public function consulta_alta(Request $request, $id_medico){
        // Roles: solo el administrador o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        // nombre y telefono del medico vienen de su cuenta en usuarios
        $consulta = Medico::join('especialidades','especialidades.id','=','medicos.id_especialidad')
        ->join('usuarios','medicos.id_usuario','=','usuarios.id')
        ->select('medicos.*','especialidades.especialidad','usuarios.nombre','usuarios.apellido_paterno',
        'usuarios.apellido_materno','usuarios.telefono')->where('medicos.id','=',$id_medico)->get();

        // lista de pacientes por si no hay sesion de paciente
        // solo cuentas de tipo paciente (no administrador ni medico)
        $usuarios = Usuario::where('tipo_usuario','=','paciente')->orderBy('nombre','asc')->get();

        // Horarios del medico segun la fecha elegida (fase 4)
        // la fecha llega con el boton "Ver horarios" (ej. ?fecha=2026-12-28)
        $fecha = $request->fecha;
        $horarios = [];
        if($fecha != null){
            $horarios = $this->horas_disponibles($id_medico, $fecha);
        }
        // return $consulta;
        return view('consultas.consulta')
        ->with('consulta',$consulta)
        ->with('usuarios',$usuarios)
        ->with('fecha',$fecha)
        ->with('horarios',$horarios);
    }

    // Regresa los bloques de 1 hora del medico para esa fecha (tabla horarios_medico)
    // cada bloque: ['hora' => '08:00', 'texto' => '08:00 - 09:00', 'ocupado' => true/false]
    private function horas_disponibles($id_medico, $fecha){
        // dia de la semana: 1 = lunes ... 7 = domingo
        $dia = Carbon::parse($fecha)->dayOfWeekIso;

        $horariosmedico = HorarioMedico::where('id_medico','=',$id_medico)
        ->where('dia_semana','=',$dia)
        ->orderBy('hora_inicio','asc')
        ->get();

        $bloques = [];
        foreach($horariosmedico as $h){
            $inicio = Carbon::parse($fecha.' '.$h->hora_inicio);
            $fin = Carbon::parse($fecha.' '.$h->hora_fin);
            while($inicio->copy()->addHour() <= $fin){
                // se revisa si ya hay una consulta del medico en esa fecha y hora
                $ocupada = Consulta::where('id_medico','=',$id_medico)
                ->where('fecha','=',$inicio->format('Y-m-d H:i:s'))
                ->count();
                $bloques[] = [
                    'hora' => $inicio->format('H:i'),
                    'texto' => $inicio->format('H:i').' - '.$inicio->copy()->addHour()->format('H:i'),
                    'ocupado' => $ocupada > 0,
                ];
                $inicio->addHour();
            }
        }
        return $bloques;
    }

    public function consulta_guardar(Request $request){
        // Roles: solo el administrador o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id_medico' => 'required|numeric',
            'fecha_consulta' => 'required|date',
            'hora_consulta' => 'required',
        ]);

        // el paciente sale de la sesion; si no hay sesion se usa el que eligieron en la lista
        // el paciente sale de la sesion; el administrador lo elige de la lista
        if(session('sessiontipo') == 'paciente'){
            $id_paciente = session('sessionidusuario');
        }else{
            $id_paciente = $request->id_paciente;
        }
        if($id_paciente == null){
            Session::flash('mensajeerror',"Selecciona un paciente");
            return redirect()->route('consulta_alta',['id' => $request->id_medico, 'fecha' => $request->fecha_consulta]);
        }

        // la hora debe estar dentro del horario del medico ese dia
        $bloques = $this->horas_disponibles($request->id_medico, $request->fecha_consulta);
        $valida = false;
        foreach($bloques as $b){
            if($b['hora'] == $request->hora_consulta){
                $valida = true;
            }
        }
        if($valida == false){
            Session::flash('mensajeerror',"El médico no atiende en ese día u hora");
            return redirect()->route('consulta_alta',['id' => $request->id_medico, 'fecha' => $request->fecha_consulta]);
        }

        $fechaHora = Carbon::parse($request->fecha_consulta . ' ' . $request->hora_consulta)->format('Y-m-d H:i:s');

        // Evitar doble reserva: mismo medico, misma fecha y hora
        $ocupada = Consulta::where('id_medico','=',$request->id_medico)
        ->where('fecha','=',$fechaHora)
        ->count();
        if($ocupada > 0){
            Session::flash('mensajeerror',"Ese horario ya está ocupado, elige otra hora");
            return redirect()->route('consulta_alta',['id' => $request->id_medico, 'fecha' => $request->fecha_consulta]);
        }

        $consulta = new Consulta;
        $consulta->id_paciente = $id_paciente;
        $consulta->id_medico = $request->id_medico;
        $consulta->fecha = $fechaHora;
        $consulta->id_status = (1);
        $consulta->motivo = $request->motivo;
        // por si dos personas reservan al mismo tiempo, la BD rechaza el duplicado (indice unico medico + fecha)
        try{
            $consulta->save();
        }catch(QueryException $e){
            Session::flash('mensajeerror',"Ese horario ya está ocupado");
            return redirect()->route('consulta_alta',['id' => $request->id_medico, 'fecha' => $request->fecha_consulta]);
        }
        Session::flash('mensaje',"La consulta ha sido registrada correctamente");
        Session::flash('notifi', "Favor de revisar tu cuenta dentro de las proximas 12 horas para verificar si tu consulta ha sido aceptada.");
        return redirect()->route('reporte_consultas');
    }

    public function reporte_consultas(){
        // Roles: solo el administrador o el medico o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','medico','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consultas = Consulta::withTrashed()
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // nombre del medico desde su cuenta de usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        ->join('especialidades','medicos.id_especialidad','=','especialidades.id')
        ->join('status','consultas.id_status','=','status.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->select('consultas.*','especialidades.especialidad','um.nombre','um.apellido_paterno',
        'um.apellido_materno','status.status','usuarios.nombre as paciente_nombre',
        'usuarios.apellido_paterno as paciente_apellido_paterno','usuarios.apellido_materno as paciente_apellido_materno');
        // Solo sus datos: el paciente ve sus consultas y el medico las que atiende
        if(session('sessiontipo') == 'paciente'){
            $consultas = $consultas->where('consultas.id_paciente','=',session('sessionidusuario'));
        }
        if(session('sessiontipo') == 'medico'){
            $consultas = $consultas->where('consultas.id_medico','=',session('sessionidmedico'));
        }
        $consultas = $consultas->get();
        // return $consultas;
        return view('consultas.reporte_consultas')->with('consultas',$consultas);
    }

    public function desactivar_consulta($id){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Consulta::find($id);
        $consulta->delete();
        Session::flash('mensajedesactiva','La consulta ha sido desactivada');
        return redirect()->route('reporte_consultas');
    }

    public function activar_consulta($id){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Consulta::withTrashed()->where('id','=',$id)->restore();
        Session::flash('mensaje','La consulta se ha restaruado');
        return redirect()->route('reporte_consultas');

    }

    public function borrar_consulta($id){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Consulta::withTrashed()->where('id','=',$id)->forceDelete();
        Session::flash('mensajeborrar','La consulta se ha restaruado');
        return redirect()->route('reporte_consultas');
    }

    public function ver_consulta($id){
        // Roles: solo el administrador o el medico o el paciente
        if(!in_array(session('sessiontipo'), ['administrador','medico','paciente'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Consulta::withTrashed()
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // nombre del medico desde su cuenta de usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        ->join('status','consultas.id_status','=','status.id')
        ->join('especialidades','medicos.id_especialidad','=','especialidades.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->select('consultas.*','especialidades.especialidad','um.nombre','um.apellido_paterno',
        'um.apellido_materno','status.status','usuarios.nombre as paciente_nombre',
        'usuarios.apellido_paterno as paciente_apellido_paterno','usuarios.apellido_materno as paciente_apellido_materno')
        ->where('consultas.id','=',$id)
        ->get();

        // Solo sus datos: el paciente solo sus consultas y el medico solo las que atiende
        if(session('sessiontipo') == 'paciente' and count($consulta) > 0 and $consulta[0]->id_paciente != session('sessionidusuario')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('reporte_consultas');
        }
        if(session('sessiontipo') == 'medico' and count($consulta) > 0 and $consulta[0]->id_medico != session('sessionidmedico')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('reporte_consultas');
        }

        $status = Status::orderBy('status','asc')->get();
        // estudios y archivos de la consulta (fase 11)
        $archivos = Archivo::where('id_consulta','=',$id)->orderBy('created_at','desc')->get();
        return view('consultas.ver_consulta')->with('consulta',$consulta)->with('status',$status)->with('archivos',$archivos);
    }

    public function modificar_consulta($id){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $consulta = Consulta::withTrashed()
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // nombre del medico desde su cuenta de usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        ->join('status','consultas.id_status','=','status.id')
        ->join('especialidades','medicos.id_especialidad','=','especialidades.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->select('consultas.*','especialidades.especialidad','um.nombre','um.apellido_paterno',
        'um.apellido_materno','status.status','usuarios.nombre as paciente_nombre',
        'usuarios.apellido_paterno as paciente_apellido_paterno','usuarios.apellido_materno as paciente_apellido_materno')
        ->where('consultas.id','=',$id)
        ->get();

        // Solo sus datos: el paciente solo sus consultas y el medico solo las que atiende
        if(session('sessiontipo') == 'paciente' and count($consulta) > 0 and $consulta[0]->id_paciente != session('sessionidusuario')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('reporte_consultas');
        }
        if(session('sessiontipo') == 'medico' and count($consulta) > 0 and $consulta[0]->id_medico != session('sessionidmedico')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('reporte_consultas');
        }

        $especialidades = Especialidad::orderBy('especialidad','asc')->get();
        // lista de medicos con su nombre de la tabla usuarios
        $medicos = Medico::join('usuarios','medicos.id_usuario','=','usuarios.id')
        ->select('medicos.*','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno')
        ->orderBy('usuarios.nombre','asc')->get();
        $status = Status::orderBy('status','asc')->get();
        // estudios y archivos de la consulta (fase 11)
        $archivos = Archivo::where('id_consulta','=',$id)->orderBy('created_at','desc')->get();
        // return $consulta;
        return view('consultas.modificar_consulta')
        ->with('archivos',$archivos)
        ->with('consulta',$consulta)
        ->with('especialidades',$especialidades)
        ->with('medicos',$medicos)
        ->with('status',$status);
    }

    public function consulta_modificada(Request $request){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $request->validate([
            'id_medico' => 'required|numeric',
            'id_status' => 'required|numeric',
            'fecha' => 'required|date',
            'peso' => 'nullable|numeric',
            'talla' => 'nullable|numeric',
            'temperatura' => 'nullable|numeric',
            'presion' => 'nullable|max:10',
        ]);

        $consulta = Consulta::withTrashed()->find($request->id);
        // el medico solo modifica las consultas que atiende
        if(session('sessiontipo') == 'medico' and $consulta->id_medico != session('sessionidmedico')){
            Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
            return redirect('reporte_consultas');
        }
        // se guarda el estatus anterior para saber si cambio (fase 12)
        $statusanterior = $consulta->id_status;
        $consulta->id_medico = $request->id_medico;
        $consulta->fecha = $request->fecha;
        // signos vitales y diagnostico (los captura el medico)
        $consulta->peso = $request->peso;
        $consulta->talla = $request->talla;
        $consulta->temperatura = $request->temperatura;
        $consulta->presion = $request->presion;
        $consulta->diagnostico = $request->diagnostico;
        $consulta->observaciones = $request->observaciones;
        $consulta->id_status = $request->id_status;
        $consulta->save();
        // return $request;

        // Aviso por correo al paciente si la consulta se confirma (2) o se cancela (5) (fase 12)
        if($statusanterior != $request->id_status && ($request->id_status == 2 || $request->id_status == 5)){
            $paciente = Usuario::find($consulta->id_paciente);
            // el nombre del medico esta en su cuenta de usuarios
            $medico = Medico::join('usuarios','medicos.id_usuario','=','usuarios.id')
            ->select('medicos.*','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno')
            ->where('medicos.id','=',$consulta->id_medico)->first();
            $estatus = Status::find($request->id_status);
            $email = $paciente->email;
            $asunto = "Tu consulta fue ".$estatus->status;
            $datos = array(
                'paciente' => $paciente->nombre.' '.$paciente->apellido_paterno.' '.$paciente->apellido_materno,
                'medico' => $medico->nombre.' '.$medico->apellido_paterno.' '.$medico->apellido_materno,
                'fecha' => $consulta->fecha,
                'estatus' => $estatus->status,
            );
            // si falla el correo la consulta ya quedo guardada, solo se avisa
            try{
                Mail::send('correos.aviso_consulta', $datos, function($msj) use($email, $asunto){
                    $msj->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
                    $msj->subject($asunto);
                    $msj->to($email);
                });
            }catch(\Exception $e){
                Session::flash('notifi', 'No se pudo enviar el correo');
            }
        }

        Session::flash('mensajemodifica',"La consulta ha sido modificada correctamente");
        return redirect()->route('reporte_consultas');
    }

    public function consultas_pdf(){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        $pdfconsulta = Consulta::withTrashed()
        ->join('medicos','consultas.id_medico','=','medicos.id')
        // nombre del medico desde su cuenta de usuario (alias um)
        ->join('usuarios as um','medicos.id_usuario','=','um.id')
        ->join('especialidades','medicos.id_especialidad','=','especialidades.id')
        ->join('status','consultas.id_status','=','status.id')
        ->join('usuarios','consultas.id_paciente','=','usuarios.id')
        ->select('consultas.*','especialidades.especialidad','um.nombre','um.apellido_paterno',
        'um.apellido_materno','status.status','usuarios.nombre as paciente_nombre',
        'usuarios.apellido_paterno as paciente_apellido_paterno','usuarios.apellido_materno as paciente_apellido_materno')
        ->get();

        $pdf = PDF::loadView('consultas.consultas_pdf',compact('pdfconsulta'));
        return $pdf->stream('pdf_consultas.pdf');
    }

    public function consultas_export(){
        // Roles: solo el administrador
        if(session('sessiontipo') != 'administrador'){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
        return $this->excel->download(new ConsultasExport, 'Consultas.xlsx');
    }

}
