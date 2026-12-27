@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">
                <div class="x_panel">
                    <h1>REPORTE MEDICAMENTOS</h1>
                     <br>
                  <div align="left">
                    <a href="{{route('altamedicamento')}}"><button type="button" class="btn btn-success" >Nuevo medicamento</button></a>
                  </div>

                  <!-- Buscador sencillo -->
                  <div class="col-md-6">
                    <input id="filtrar" type="text" class="form-control" placeholder="BUSCAR ...">
                  </div>
                  <br>

                  @include('partials.mensajes')

                    <table class="table table-dark">
                      <thead>
                        <tr>
                             <th scope="col">Clave</th>
                             <th scope="col">Nombre</th>
                             <th scope="col">Presentación</th>
                             <th scope="col">Precio</th>
                             <th scope="col">Operaciones</th>
                        </tr>
                      </thead>
                      <tbody class="buscar">
                          @foreach($consulta as $c)
             <tr>
               <th scope="row">{{$c->id}}</th>
                <td>{{$c->nombre}}</td>
                <td>{{$c->presentacion}}</td>
                <td>${{$c->precio}}</td>
               <td>
                <a href="{{route('modificamedicamento',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-info">Modificar</button>
                </a>
                 @if($c->deleted_at)
                <a href="{{route('activamedicamento',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-warning">Activar</button>
                </a>
                <a href="{{route('borrarmedicamento',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Borrar</button>
                </a>
                @else
                <a href="{{route('desactivamedicamento',['id'=>$c->id])}}">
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
<script src="http://code.jquery.com/jquery-2.1.4.min.js" type="text/javascript"></script>
<script src="{{ URL::asset ('js/filtrar.js') }}"></script>
@endsection
