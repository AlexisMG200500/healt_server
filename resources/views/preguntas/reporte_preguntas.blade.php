@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Reporte Preguntas Encuesta COVID</h4>
        </div>
        <div>
          <a href="{{route('alta_pregunta')}}">
            <button type="button" class="btn btn-primary pull-right">Nueva pregunta</button>
          </a>
        </div>

        <!--Sesiones Flash -->
        @include('partials.mensajes')

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <th> Clave </th>
                <th> Orden </th>
                <th> Pregunta </th>
                <th> Operaciones </th>
              </thead>
              <tbody>
                @foreach($consulta as $c)
                <tr>
                  <td>{{$c->id}}</td>
                  <td>{{$c->orden}}</td>
                  <td>{{$c->pregunta}}</td>
                  <td>
                    {{-- Activo (deleted_at vacio): Modificar y Desactivar --}}
                    @if($c->deleted_at == null)
                    <a href="{{route('modificar_pregunta',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-info btn-sm">Modificar</button>
                    </a>
                    <a href="{{route('desactivar_pregunta',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-warning btn-sm">Desactivar</button>
                    </a>
                    {{-- Desactivado (deleted_at con fecha): solo Activar y Borrar --}}
                    @else
                    <a href="{{route('activar_pregunta',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-success btn-sm">Activar</button>
                    </a>
                    <a href="{{route('borrar_pregunta',['id'=>$c->id])}}">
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
@endsection
