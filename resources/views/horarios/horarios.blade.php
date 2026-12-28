@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Horarios de {{$medico->nombre}} {{$medico->apellido_paterno}} {{$medico->apellido_materno}}</h4>
        </div>
        <div>
          <a href="{{route('alta_horario',['id'=>$medico->id])}}"><button type="button" class="btn btn-primary pull-right" >Nuevo horario</button></a>
          <a href="{{route('reporte_horarios')}}"><button type="button" class="btn btn-secondary pull-right" >Regresar</button></a>
        </div>

        <!--Sesiones Flash -->
        @include('partials.mensajes')

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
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
                  <td>{{$c->id}}</td>
                  <td>{{$dias[$c->dia_semana]}}</td>
                  <td>{{ \Carbon\Carbon::parse($c->hora_inicio)->format('H:i') }}</td>
                  <td>{{ \Carbon\Carbon::parse($c->hora_fin)->format('H:i') }}</td>
                  <td>
                    <a href="{{route('borrar_horario',['id'=>$c->id])}}">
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
