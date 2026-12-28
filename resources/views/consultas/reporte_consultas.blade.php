@extends('plantilla')

@section('contenido')

@include('partials.estilos_tabla')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Reportes de consulta</h4>
        </div>
        <div>
        
          
          {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
          <a href="{{route('consultas_pdf')}}">
            <img src="{{ asset('pdf.png') }}" width="55" height="55" style="float: right"/>
          </a>
          <a href="{{route('consultas_export')}}">
            <img src="{{ asset('excel.png') }}" width="55" height="55" style="float: right"/>
          </a> 
          @endif
          
          
        </div>
        <div class="col-md-8">
          <div class="busqueda">
              <input id="filtrar" type="text" class="form-control" placeholder="BUSCAR ...">
          </div>
        </div>

         <!-- Sesiones Flash -->
        <div class="mensaje" id="mensaje">
              @include('partials.mensajes')
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table" >
              <thead class=" text-primary">
                <th> Clave </th>
                <th> Fecha </th>
                <th> Paciente </th>
                
                <th> Área </th>
                <th> Médico </th>
                <th> Estatus </th>
                <th> Operaciones </th>
              </thead>

              <tbody class="buscar">
                @foreach($consultas as $consulta)
                  <tr>
                    <td>{{$consulta->id}}</td>
                    <td>{{$consulta->fecha}}</td>
                    <td>{{$consulta->paciente_nombre}} {{$consulta->paciente_apellido_paterno}} {{$consulta->paciente_apellido_materno}}</td>                    
                    <td>{{$consulta->especialidad}}</td>
                    <td>{{$consulta->nombre}} {{$consulta->apellido_paterno}} {{$consulta->apellido_materno}}</td>
                    <td>{{$consulta->status}}</td>
                    <td>
                    
                              {{-- Consulta activa (deleted_at vacio): Modificar, Ver consulta y Desactivar --}}
                              @if($consulta->deleted_at == null)
                                {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                                <a href="{{route('modificar_consulta',$consulta->id)}}">
                                <button type="button" class="btn btn-info btn-sm">Modificar</button>
                                </a>
                                @endif

                                <a href="{{route('ver_consulta',$consulta->id)}}">
                                <button type="button" class="btn btn-success btn-sm">Ver consulta</button>
                                </a>

                                {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                                <a href="{{route('desactivar_consulta',$consulta->id)}}">
                                <button type="button" class="btn btn-warning btn-sm">Desactivar</button>
                                </a>
                                @endif
                              {{-- Consulta desactivada (deleted_at con fecha): solo Activar y Borrar --}}
                              @else
                                {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                                <a href="{{route('activar_consulta',$consulta->id)}}">
                                <button type="button" class="btn btn-success btn-sm">Activar</button>
                                </a>

                                <a href="{{route('borrar_consulta',$consulta->id)}}">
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

<head>
<script src="http://code.jquery.com/jquery-2.1.4.min.js" type="text/javascript"></script>
      <script src="{{ URL::asset ('js/filtrar.js') }}"></script>
      <script type="text/javascript">
        $("document").ready(function(){
          setTimeout(function(){
          $("#mensaje").remove();
        }, 5000 );
        });
      </script>
</head>

@stop
