@extends('plantilla')

@section('contenido')
@include('partials.estilos_tabla')


<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Reporte Municipios</h4>
        </div>
        <div>
          <a href="{{route('alta_municipio')}}">
            <button type="button" class="btn btn-primary pull-right">Nuevo municipio</button>
          </a>
        </div>
        <div class="col-12 col-md-8">
                    <div class="busqueda">
                        <input id="filtrar" type="text" class="form-control" placeholder="BUSCAR ...">
                    </div>
                </div>

        <!--Sesiones Flash -->
        <div class="mensaje" name="mensaje" id="mensaje">
              @include('partials.mensajes')
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <th> Clave </th>
                <th> Municipio </th>
                <th> Médicos </th>
                <th> Pacientes </th>
                <th> Operaciones </th>
              </thead>

              <tbody class="buscar">
                @foreach($consulta as $c)
                  <tr>
                    <td>{{$c->id}}</td>
                    <td>{{$c->municipio}}</td>
                    <td>{{$c->total_medicos}}</td>
                    <td>{{$c->total_pacientes}}</td>
                    <td>
                      {{-- Activo (deleted_at vacio): Modificar y Desactivar --}}
                      @if($c->deleted_at == null)
                        <a href="{{route('modificar_municipio',['id'=>$c->id])}}">
                          <button type="button" class="btn btn-info btn-sm">Modificar</button>
                        </a>
                        <a href="{{route('desactivar_municipio',['id'=>$c->id])}}">
                          <button type="button" class="btn btn-warning btn-sm">Desactivar</button>
                        </a>
                      {{-- Desactivado (deleted_at con fecha): solo Activar y Borrar --}}
                      @else
                        <a href="{{route('activar_municipio',['id'=>$c->id])}}">
                          <button type="button" class="btn btn-success btn-sm">Activar</button>
                        </a>
                        <a href="{{route('borrar_municipio',['id'=>$c->id])}}" onclick="return confirm('¿Seguro que deseas borrarlo?')">
                          <button type="button" class="btn btn-danger btn-sm">Borrar</button>
                        </a>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<head>
<script src="http://code.jquery.com/jquery-2.1.4.min.js" type="text/javascript"></script>
      <script src="{{ URL::asset ('js/filtrar.js') }}"></script>
      <script type="text/javascript">
        $("document").ready(function(){
          setTimeout(function(){
          $("#mensaje").remove();
        }, 2000 );
        });
      </script>
</head>
@stop
