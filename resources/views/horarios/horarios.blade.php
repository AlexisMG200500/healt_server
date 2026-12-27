@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">
                <div class="x_panel">
                    <h1>HORARIOS DE {{$medico->nombre}} {{$medico->apellido_paterno}} {{$medico->apellido_materno}}</h1>
                     <br>
                  <div align="left">
                    <a href="{{route('alta_horario',['id'=>$medico->id])}}"><button type="button" class="btn btn-success" >Nuevo horario</button></a>
                    <a href="{{route('reporte_horarios')}}"><button type="button" class="btn btn-primary" >Regresar</button></a>

                  @include('partials.mensajes')
                 </div>

                    <table class="table table-dark">
                      <thead>
                        <tr>
                             <th scope="col">Clave</th>
                             <th scope="col">Día</th>
                             <th scope="col">Hora inicio</th>
                             <th scope="col">Hora fin</th>
                             <th scope="col">Operaciones</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach($consulta as $c)
             <tr>
               <th scope="row">{{$c->id}}</th>
                <td>{{$dias[$c->dia_semana]}}</td>
                <td>{{ \Carbon\Carbon::parse($c->hora_inicio)->format('H:i') }}</td>
                <td>{{ \Carbon\Carbon::parse($c->hora_fin)->format('H:i') }}</td>
               <td>
                <a href="{{route('borrar_horario',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Borrar</button>
                </a>
               </td>
             </tr>
           @endforeach
                        </tbody>
                    </table>
              </div>
        </div>
@endsection
