@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">

                <div class="x_panel">
                    <h1>REPORTE PREGUNTAS ENCUESTA COVID</h1>
                     <br>
                  <div align="left">
                    <a href="{{route('alta_pregunta')}}"><button type="button" class="btn btn-success" >Nueva pregunta</button></a>


                  @include('partials.mensajes')
                 </div>


                    <table class="table table-dark">
                      <thead>
                        <tr>
                             <th scope="col">clave</th>
                             <th scope="col">Orden</th>
                             <th scope="col">Pregunta</th>
                             <th scope="col">Operaciones</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach($consulta as $c)
             <tr>
               <th scope="row">{{$c->id}}</th>
                <td>{{$c->orden}}</td>
                <td>{{$c->pregunta}}</td>

               <td>
                <a href="{{route('modificar_pregunta',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-info">Modificar</button>
                </a>
                 @if($c->deleted_at)
                <a href="{{route('activar_pregunta',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-warning">Activar</button>
                </a>
                <a href="{{route('borrar_pregunta',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Borrar</button>
                </a>
                @else
                <a href="{{route('desactivar_pregunta',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Desactivar</button>
                </a>
                @endif
               </td>
             </tr>
           @endforeach
                        </tbody>
                    </table>

              </div>
        </div>
@endsection
