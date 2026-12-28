@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Encuesta de {{$consulta->nombre}} {{$consulta->apellido_paterno}} {{$consulta->apellido_materno}}</h4>
          <p class="card-category">Detalle de la encuesta COVID</p>
        </div>
        <div>
          <a href="{{route('reporte_encuestas')}}">
            <button type="button" class="btn btn-primary pull-right">Regresar al reporte</button>
          </a>
        </div>

        <div class="card-body">
          <!-- Datos de la encuesta -->
          <p><strong>Clave:</strong> {{$consulta->id}}</p>
          <p><strong>Paciente:</strong> {{$consulta->nombre}} {{$consulta->apellido_paterno}} {{$consulta->apellido_materno}}</p>
          <p><strong>Fecha:</strong> {{$consulta->fecha}}</p>
          <p><strong>Resultado:</strong>
            @if($consulta->resultado == 'apto')
            <span class="badge badge-success">APTO</span>
            @else
            <span class="badge badge-danger">NO APTO</span>
            @endif
          </p>

          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <th> Orden </th>
                <th> Pregunta </th>
                <th> Respuesta </th>
              </thead>
              <tbody>
                @foreach($respuestas as $r)
                <tr>
                  <td>{{$r->orden}}</td>
                  <td>{{$r->pregunta}}</td>
                  <td>
                    @if($r->respuesta)
                    <span class="badge badge-danger">Sí</span>
                    @else
                    <span class="badge badge-success">No</span>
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
