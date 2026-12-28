@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Reporte Cupones</h4>
        </div>
        <div>
          <a href="{{route('alta_cupon')}}"><button type="button" class="btn btn-primary pull-right" >Nuevo cupón</button></a>
        </div>
        <div class="col-md-8">
          <div class="busqueda">
            <!-- Buscar cupón por código -->
            <form class="form-inline" action="{{route('reporte_cupones')}}" method="GET">
              <input class="form-control mr-sm-2" type="text" name="buscar" value="{{$buscar}}" placeholder="Buscar código">
              <button class="btn btn-primary btn-sm" type="submit">Buscar</button>
            </form>
          </div>
        </div>

        <!--Sesiones Flash -->
        @include('partials.mensajes')

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <tr>
                  <th scope="col">clave</th>
                  <th scope="col">Código</th>
                  <th scope="col">Descuento</th>
                  <th scope="col">Descripción</th>
                  <th scope="col">Vence</th>
                  <th scope="col">Paciente</th>
                  <th scope="col">Usado</th>
                  <th scope="col">Operaciones</th>
                </tr>
              </thead>
              <tbody>
                @foreach($consulta as $c)
                <tr>
                  <td>{{$c->id}}</td>
                  <td>{{$c->codigo}}</td>
                  <td>{{$c->porcentaje}} %</td>
                  <td>{{$c->descripcion}}</td>
                  <td>
                    {{$c->fecha_vencimiento}}
                    <!-- Si la fecha ya pasó el cupón está vencido -->
                    @if($c->fecha_vencimiento < date('Y-m-d'))
                    <span class="badge badge-danger">Vencido</span>
                    @else
                    <span class="badge badge-success">Vigente</span>
                    @endif
                  </td>
                  <td>
                    @if($c->nombre)
                    {{$c->nombre}} {{$c->apellido_paterno}} {{$c->apellido_materno}}
                    @else
                    Cualquiera
                    @endif
                  </td>
                  <td>
                    <!-- Si hay un pago con este cupón ya fue usado -->
                    @if($c->id_pago)
                    <span class="badge badge-warning">Usado en pago #{{$c->id_pago}}</span>
                    @else
                    <span class="badge badge-success">Disponible</span>
                    @endif
                  </td>
                  <td>
                    {{-- Activo (deleted_at vacio): Modificar y Desactivar --}}
                    @if($c->deleted_at == null)
                    <a href="{{route('modificar_cupon',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-info btn-sm">Modificar</button>
                    </a>
                    <a href="{{route('desactivar_cupon',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-warning btn-sm">Desactivar</button>
                    </a>
                    {{-- Desactivado (deleted_at con fecha): solo Activar y Borrar --}}
                    @else
                    <a href="{{route('activar_cupon',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-success btn-sm">Activar</button>
                    </a>
                    <a href="{{route('borrar_cupon',['id'=>$c->id])}}">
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
