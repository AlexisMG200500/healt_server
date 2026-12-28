<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\Models\Evento;
use App\Models\Consulta;
use App\Models\Medico;


class EventosController extends Controller
{
     public function evento_formulario(){
         // Roles: solo el administrador o el medico
         if(!in_array(session('sessiontipo'), ['administrador','medico'])){
             Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
             return redirect('principal');
         }
      // lista de medicos para el evento (es opcional)
      // el nombre del medico esta en la tabla usuarios
      $medicos = Medico::join('usuarios','medicos.id_usuario','=','usuarios.id')
      ->select('medicos.*','usuarios.nombre','usuarios.apellido_paterno','usuarios.apellido_materno')
      ->orderBy('usuarios.nombre','asc')->get();
      return view("calendario/form")->with('medicos',$medicos);
    }

    // Guarda el evento del formulario calendario/form en la tabla eventos
    // (en el proyecto viejo la ruta existia pero faltaba este metodo)
    public function evento_crear(Request $request){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }
      $request->validate([
        'titulo' => 'required|max:255',
        'descripcion' => 'required|max:100',
        'fecha' => 'required|date',
        'hora' => 'required',
        'fecha_fin' => 'nullable|date',
      ]);

      $evento = new Evento;
      $evento->titulo = $request->titulo;
      $evento->descripcion = $request->descripcion;
      // el medico es opcional
      $evento->id_medico = $request->id_medico;
      // fecha_inicio es datetime: se junta fecha y hora
      $evento->fecha_inicio = $request->fecha . ' ' . $request->hora;
      // fecha_fin solo si viene (fecha y hora de fin)
      if($request->fecha_fin != null){
        $evento->fecha_fin = $request->fecha_fin . ' ' . ($request->hora_fin ?: '00:00');
      }
      $evento->save();

      return back()->with('success', 'Evento guardado correctamente');
    }
    
    public function evento_detalles($idconsulta){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }

      // se trae el nombre del paciente con join a usuarios
      $consulta = Consulta::join('usuarios','consultas.id_paciente','=','usuarios.id')
      ->select('consultas.*','usuarios.nombre as paciente_nombre',
      'usuarios.apellido_paterno as paciente_apellido_paterno','usuarios.apellido_materno as paciente_apellido_materno')
      ->where('consultas.id','=',$idconsulta)
      ->first();

      // el medico solo ve el detalle de sus consultas
      if(session('sessiontipo') == 'medico' and $consulta != null and $consulta->id_medico != session('sessionidmedico')){
        Session::flash('mensajeerror', 'No tienes permiso para ver ese registro.');
        return redirect('calendario');
      }

      return view("calendario/evento",[
        "event" => $consulta
      ]);

    }


    // =================== CALENDARIO =====================

    public function calendario(){
        // Roles: solo el administrador o el medico
        if(!in_array(session('sessiontipo'), ['administrador','medico'])){
            Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
            return redirect('principal');
        }

       $month = date("Y-m");
       //
       $data = $this->calendar_month($month);
       $mes = $data['month'];
       // obtener mes en espanol
       $mespanish = $this->spanish_month($mes);
       $mes = $data['month'];

       return view("calendario/calendario",[
         'data' => $data,
         'mes' => $mes,
         'mespanish' => $mespanish
       ]);

   }

   public function calendario_mes($month){
       // Roles: solo el administrador o el medico
       if(!in_array(session('sessiontipo'), ['administrador','medico'])){
           Session::flash('mensajeerror', 'No tienes permiso para entrar a esa seccion.');
           return redirect('principal');
       }

      $data = $this->calendar_month($month);
      $mes = $data['month'];
      // obtener mes en espanol
      $mespanish = $this->spanish_month($mes);
      $mes = $data['month'];

      return view("calendario/calendario",[
        'data' => $data,
        'mes' => $mes,
        'mespanish' => $mespanish
      ]);

    }

    public static function calendar_month($month){
      //$mes = date("Y-m");
      $mes = $month;
      //sacar el ultimo de dia del mes
      $daylast =  date("Y-m-d", strtotime("last day of ".$mes));
      //sacar el dia de dia del mes
      $fecha      =  date("Y-m-d", strtotime("first day of ".$mes));
      $daysmonth  =  date("d", strtotime($fecha));
      $montmonth  =  date("m", strtotime($fecha));
      $yearmonth  =  date("Y", strtotime($fecha));
      // sacar el lunes de la primera semana
      $nuevaFecha = mktime(0,0,0,$montmonth,$daysmonth,$yearmonth);
      $diaDeLaSemana = date("w", $nuevaFecha);
      $nuevaFecha = $nuevaFecha - ($diaDeLaSemana*24*3600); //Restar los segundos totales de los dias transcurridos de la semana
      $dateini = date ("Y-m-d",$nuevaFecha);
      //$dateini = date("Y-m-d",strtotime($dateini."+ 1 day"));
      // numero de primer semana del mes
      $semana1 = date("W",strtotime($fecha));
      // numero de ultima semana del mes
      $semana2 = date("W",strtotime($daylast));
      // semana todal del mes
      // en caso si es diciembre
      if (date("m", strtotime($mes))==12) {
          $semana = 5;
      }
      else {
        $semana = ($semana2-$semana1)+1;
      }
      // semana todal del mes
      $datafecha = $dateini;
      $calendario = array();
      $iweek = 0;
      while ($iweek < $semana):
          $iweek++;
          //echo "Semana $iweek <br>";
          //
          $weekdata = [];
          for ($iday=0; $iday < 7 ; $iday++){
            // code...
            $datafecha = date("Y-m-d",strtotime($datafecha."+ 1 day"));
            $datanew['mes'] = date("M", strtotime($datafecha));
            $datanew['dia'] = date("d", strtotime($datafecha));
            $datanew['fecha'] = $datafecha;
            //AGREGAR CONSULTAS EVENTO
            $datanew['consulta'] = Consulta::join('usuarios','consultas.id_paciente','=','usuarios.id')
            ->select('consultas.*','usuarios.nombre as paciente_nombre','usuarios.apellido_paterno as paciente_apellido_paterno','usuarios.apellido_materno as paciente_apellido_materno')
            ->whereDate("consultas.fecha",$datafecha);
            // el medico solo ve sus consultas en el calendario
            if(session('sessiontipo') == 'medico'){
              $datanew['consulta'] = $datanew['consulta']->where('consultas.id_medico','=',session('sessionidmedico'));
            }
            $datanew['consulta'] = $datanew['consulta']->get();
            //AGREGAR EVENTOS (campañas, platicas...) por fecha_inicio
            $datanew['evento'] = Evento::whereDate("fecha_inicio",$datafecha)->get();

            array_push($weekdata,$datanew);
          }
          $dataweek['semana'] = $iweek;
          $dataweek['datos'] = $weekdata;
          //$datafecha['horario'] = $datahorario;
          array_push($calendario,$dataweek);
      endwhile;
      $nextmonth = date("Y-M",strtotime($mes."+ 1 month"));
      $lastmonth = date("Y-M",strtotime($mes."- 1 month"));
      $month = date("M",strtotime($mes));
      $yearmonth = date("Y",strtotime($mes));
      //$month = date("M",strtotime("2019-03"));
      $data = array(
        'next' => $nextmonth,
        'month'=> $month,
        'year' => $yearmonth,
        'last' => $lastmonth,
        'calendar' => $calendario,
      );
      return $data;
    }

    public static function spanish_month($month)
    {

        $mes = $month;
        if ($month=="Jan") {
          $mes = "Enero";
        }
        elseif ($month=="Feb")  {
          $mes = "Febrero";
        }
        elseif ($month=="Mar")  {
          $mes = "Marzo";
        }
        elseif ($month=="Apr") {
          $mes = "Abril";
        }
        elseif ($month=="May") {
          $mes = "Mayo";
        }
        elseif ($month=="Jun") {
          $mes = "Junio";
        }
        elseif ($month=="Jul") {
          $mes = "Julio";
        }
        elseif ($month=="Aug") {
          $mes = "Agosto";
        }
        elseif ($month=="Sep") {
          $mes = "Septiembre";
        }
        elseif ($month=="Oct") {
          $mes = "Octubre";
        }
        elseif ($month=="Nov") {
          $mes = "Noviembre";
        }
        elseif ($month=="Dec") {
          $mes = "Diciembre";
        }
        else {
          $mes = $month;
        }
        return $mes;
    }

}
