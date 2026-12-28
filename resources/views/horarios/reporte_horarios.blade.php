@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Horarios de Médicos</h4>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <tr>
                  <th scope="col">Clave</th>
                  <th scope="col">Médico</th>
                  <th scope="col">Especialidad</th>
                  <th scope="col">Operaciones</th>
                </tr>
              </thead>
              <tbody>
                @foreach($medicos as $m)
                <tr>
                  <td>{{$m->id}}</td>
                  <td>{{$m->nombre}} {{$m->apellido_paterno}} {{$m->apellido_materno}}</td>
                  <td>{{$m->especialidad}}</td>
                  <td>
                    <a href="{{route('horarios',['id'=>$m->id])}}">
                      <button type="button" class="btn btn-info btn-sm">Ver horarios</button>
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
