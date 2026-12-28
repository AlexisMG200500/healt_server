@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Reporte Encuestas COVID</h4>
        </div>
        <div>
          <a href="{{route('encuesta_covid')}}">
            <button type="button" class="btn btn-primary pull-right">Nueva encuesta</button>
          </a>
        </div>

        <!--Sesiones Flash -->
        @include('partials.mensajes')

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <th> Clave </th>
                <th> Paciente </th>
                <th> Fecha </th>
                <th> Respuestas "Sí" </th>
                <th> Resultado </th>
                <th> Operaciones </th>
              </thead>
              <tbody>
                @foreach($consulta as $c)
                <tr>
                  <td>{{$c->id}}</td>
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
                      <button type="button" class="btn btn-success btn-sm">Ver</button>
                    </a>
                    <a href="{{route('borrar_encuesta',['id'=>$c->id])}}" onclick="return confirm('¿Seguro que quieres borrar esta encuesta?')">
                      <button type="button" class="btn btn-danger btn-sm">Borrar</button>
                    </a>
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
