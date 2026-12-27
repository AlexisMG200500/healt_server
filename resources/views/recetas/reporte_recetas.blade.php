@extends('plantilla')

@section('contenido')
@include('partials.estilos_tabla')


<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Reporte Recetas</h4>
        </div>
        <div>
        </div>
        <div>
        {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
        <a href="{{route('recetas_export')}}">
                        <img src="{{ asset('excel.png') }}" width="55" height="55" style="float: right" />
                    </a>
          <a href="{{route('recetas_pdf')}}">
                          <img src="{{ asset('pdf.png') }}" width="55" height="55" style="float: right" />
                      </a>
        @endif
          {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
          <a href="{{route ('vista_receta')}}">
              <button type="submit" class="btn btn-primary pull-right">Nueva receta</button>
            </a>
          @endif
        </div>
        <div class="col-md-8">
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
                <th> Fecha </th>
                <th> Paciente </th>
                <th> Médico </th>
                <th> Consulta </th>
                <th> Indicaciones </th>
                <th> Total a pagar </th>
                <th> Operaciones </th>
              </thead>

              <tbody class="buscar">
                @foreach($consulta as $c)
                  <tr>
                    <td>{{$c->id}}</td>
                    <td>{{$c->fecha}}</td>
                    <td>{{$c->paciente}} {{$c->paciente_paterno}}</td>
                    <td>{{$c->medico}} {{$c->medico_paterno}}</td>
                    <td>{{$c->id_consulta}} </td>
                    <td>{{$c->indicaciones}} </td>
                    <td>${{$c->total}}</td>
                    <td>
                              <a href="{{route('receta_pdf',['idreceta'=>$c->id])}}">
                              <button type="button" class="btn btn-success btn-sm">Imprimir Receta</button>
                              </a>
                              {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                              <a href="{{route('borrar_receta',['idreceta'=>$c->id])}}">
                              <button type="button" class="btn btn-danger btn-sm">Borrar</button>
                              </a>
                              @endif
                              {{-- Pago de la receta --}}
                              @if($c->id_pago)
                              <span class="badge badge-success">Pagada</span>
                              @else
                              {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                              <a href="{{route('alta_pago',['id_receta'=>$c->id])}}">
                              <button type="button" class="btn btn-primary btn-sm">Pagar</button>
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
