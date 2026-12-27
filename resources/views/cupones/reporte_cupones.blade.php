@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">
            <nav class="navbar navbar-expand-lg navbar-dark ">
  <a class="navbar-brand" href="#"></a>
  <div class="collapse navbar-collapse" id="navbarColor01">
    <ul class="navbar-nav mr-auto">
    </ul>
    <!-- Buscar cupón por código -->
    <form class="form-inline my-2 my-lg-0" action="{{route('reporte_cupones')}}" method="GET">
      <input class="form-control mr-sm-2" type="text" name="buscar" value="{{$buscar}}" placeholder="Buscar código">
      <button class="btn btn-primary my-2 my-sm-0" type="submit">Buscar</button>
    </form>
  </div>
</nav>

                <div class="x_panel">
                    <h1>REPORTE CUPONES</h1>
                     <br>
                  <div align="left">
                    <a href="{{route('alta_cupon')}}"><button type="button" class="btn btn-success" >Nuevo cupón</button></a>


                  @include('partials.mensajes')
                 </div>


                    <table class="table table-dark">
                      <thead>
                        <tr>
                             <th scope="col">clave</th>
                             <th scope="col">Código</th>
                             <th scope="col">Descuento</th>
                             <th scope="col">Descripción</th>
                             <th scope="col">Vence</th>
                             <th scope="col">Paciente</th>
                             <th scope="col">Usado</th>
                             <th scope="col">Consulta</th>
                             <th scope="col">Operaciones</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach($consulta as $c)

             <tr>
               <th scope="row">{{$c->id}}</th>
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
                  @if($c->usado)
                  Sí
                  @else
                  No
                  @endif
                </td>
                <td>{{$c->id_consulta}}</td>

               <td>
                <a href="{{route('modificar_cupon',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-info">Modificar</button>
                </a>
                 @if($c->deleted_at)
                <a href="{{route('activar_cupon',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-warning">Activar</button>
                </a>
                <a href="{{route('borrar_cupon',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Borrar</button>
                </a>
                @else
                <a href="{{route('desactivar_cupon',['id'=>$c->id])}}">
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
@endsection
