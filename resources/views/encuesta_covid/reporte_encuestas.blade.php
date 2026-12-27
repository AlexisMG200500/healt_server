@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">

                <div class="x_panel">
                    <h1>REPORTE ENCUESTAS COVID</h1>
                     <br>
                  <div align="left">
                    <a href="{{route('encuesta_covid')}}"><button type="button" class="btn btn-success" >Nueva encuesta</button></a>


                  @include('partials.mensajes')
                 </div>


                    <table class="table table-dark">
                      <thead>
                        <tr>
                             <th scope="col">clave</th>
                             <th scope="col">Paciente</th>
                             <th scope="col">Fecha</th>
                             <th scope="col">Respuestas "Sí"</th>
                             <th scope="col">Resultado</th>
                             <th scope="col">Operaciones</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach($consulta as $c)
             <tr>
               <th scope="row">{{$c->id}}</th>
                <td>{{$c->nombre}} {{$c->apellido_paterno}} {{$c->apellido_materno}}</td>
                <td>{{$c->fecha}}</td>
                <td>{{(int) $c->cuantossi}} de {{$c->cuantas}}</td>
                <td>
                  @if($c->resultado == 'apto')
                  <span class="badge badge-success">APTO</span>
                  @else
                  <span class="badge badge-danger">NO APTO</span>
                  @endif
                </td>
               <td>
                <a href="{{route('ver_encuesta',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-info">Ver</button>
                </a>
                <a href="{{route('borrar_encuesta',['id'=>$c->id])}}" onclick="return confirm('¿Seguro que quieres borrar esta encuesta?')">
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
