@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Reporte Medicamentos</h4>
        </div>
        <div>
          {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
          <a href="{{route('alta_medicamento')}}"><button type="button" class="btn btn-primary pull-right" >Nuevo medicamento</button></a>
          @endif
        </div>
        <!-- Buscador sencillo -->
        <div class="col-md-8">
          <div class="busqueda">
            <input id="filtrar" type="text" class="form-control" placeholder="BUSCAR ...">
          </div>
        </div>

        <!--Sesiones Flash -->
        @include('partials.mensajes')

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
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
                  <td>{{$c->id}}</td>
                  <td>{{$c->nombre}}</td>
                  <td>{{$c->presentacion}}</td>
                  <td>${{$c->precio}}</td>
                  <td>
                    {{-- Activo (deleted_at vacio): Modificar y Desactivar --}}
                    @if($c->deleted_at == null)
                    {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                    <a href="{{route('modificar_medicamento',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-info btn-sm">Modificar</button>
                    </a>
                    @endif
                    {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                    <a href="{{route('desactivar_medicamento',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-warning btn-sm">Desactivar</button>
                    </a>
                    @endif
                    {{-- Desactivado (deleted_at con fecha): solo Activar y Borrar --}}
                    @else
                    {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                    <a href="{{route('activar_medicamento',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-success btn-sm">Activar</button>
                    </a>
                    <a href="{{route('borrar_medicamento',['id'=>$c->id])}}">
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
<script src="http://code.jquery.com/jquery-2.1.4.min.js" type="text/javascript"></script>
<script src="{{ URL::asset ('js/filtrar.js') }}"></script>
@endsection
