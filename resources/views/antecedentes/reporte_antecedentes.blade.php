@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Historial Clínico</h4>
          <p class="card-category">Paciente: {{$paciente->nombre}} {{$paciente->apellido_paterno}} {{$paciente->apellido_materno}}</p>
        </div>
        <div>
          {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
          <a href="{{route('alta_antecedente',['id_paciente'=>$paciente->id])}}"><button type="button" class="btn btn-primary pull-right" >Nuevo antecedente</button></a>
          @endif
          {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
          <a href="{{route('consulta_usuarios')}}"><button type="button" class="btn btn-secondary pull-right" >Regresar a pacientes</button></a>
          @endif
        </div>

        <!--Sesiones Flash -->
        @include('partials.mensajes')

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <tr>
                  <th scope="col">Clave</th>
                  <th scope="col">Tipo</th>
                  <th scope="col">Descripcion</th>
                  <th scope="col">Fecha de registro</th>
                  <th scope="col">Operaciones</th>
                </tr>
              </thead>
              <tbody>
                @foreach($consulta as $c)
                <tr>
                  <td>{{$c->id}}</td>
                  <td>{{$c->tipo}}</td>
                  <td>{{$c->descripcion}}</td>
                  <td>{{$c->created_at}}</td>
                  <td>
                    {{-- Activo (deleted_at vacio): Modificar y Desactivar --}}
                    @if($c->deleted_at == null)
                    {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                    <a href="{{route('modificar_antecedente',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-info btn-sm">Modificar</button>
                    </a>
                    @endif
                    {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                    <a href="{{route('desactivar_antecedente',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-warning btn-sm">Desactivar</button>
                    </a>
                    @endif
                    {{-- Desactivado (deleted_at con fecha): solo Activar y Borrar --}}
                    @else
                    {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                    <a href="{{route('activar_antecedente',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-success btn-sm">Activar</button>
                    </a>
                    <a href="{{route('borrar_antecedente',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-danger btn-sm">Borrar</button>
                    </a>
                    @endif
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
