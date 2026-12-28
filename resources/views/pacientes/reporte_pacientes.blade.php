@extends('plantilla')

@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title ">Reporte pacientes</h4>
                </div>
                <div>
                    {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                    <a href="{{route('pacientes_export')}}">
                        <img src="{{ asset('excel.png') }}" width="55" height="55" style="float: right" />
                    </a>
                    <a href="{{route('pacientes_pdf')}}">
                        <img src="{{ asset('pdf.png') }}" width="55" height="55" style="float: right" />
                    </a>
                    <a href="{{route('alta_pacientes')}}">
                        <button type="submit" class="btn btn-primary pull-right">Nuevo paciente</button>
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
                                <th>Clave</th>
                                <th>Nombre</th>
                                <th>Edad</th>
                                <th>Sexo</th>
                                <th>Tipo de sangre</th>
                                <th>Telefono</th>
                                <th>Correo electronico</th>
                                <th>Domicilio</th>
                                <th>Operaciones</th>
                            </thead>

                            <tbody class="buscar">
                                @foreach($res as $c)

                                <tr>
                                    <td>{{$c->id}}</td>
                                    <td>{{$c->apellido_paterno}} {{$c->apellido_materno}} {{$c->nombre}}</td>
                                    <td>{{$c->edad}}</td>
                                    <td>{{$c->sexo}}</td>
                                    <td>{{$c->tipo_sangre}}</td>
                                    <td>{{$c->telefono}}</td>
                                    <td>{{$c->email}}</td>
                                    <td>{{$c->direccion}}</td>

                                    <td>
                                        {{-- Activo (deleted_at vacio): Modificar, Historial y Desactivar --}}
                                        @if($c->deleted_at == null)
                                        {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                                        <a href="{{route('modificar_paciente',['idusuario'=>$c->id])}}">
                                            <button type="button" class="btn btn-info btn-sm">Modificar</button>
                                        </a>
                                        @endif
                                        {{-- Historial clinico del paciente --}}
                                        <a href="{{route('antecedentes',['id_paciente'=>$c->id])}}">
                                            <button type="button" class="btn btn-primary btn-sm">Historial</button>
                                        </a>
                                        {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                                        <a href="{{route('desactivar_paciente',['idusuario'=>$c->id])}}">
                                            <button type="button" class="btn btn-warning btn-sm">Desactivar</button>
                                        </a>
                                        @endif
                                        {{-- Desactivado (deleted_at con fecha): solo Activar y Borrar --}}
                                        @else
                                        {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                                        <a href="{{route('activar_paciente',['idusuario'=>$c->id])}}">
                                            <button type="button" class="btn btn-success btn-sm">Activar</button>
                                        </a>
                                        <a href="{{route('borrar_paciente',['idusuario'=>$c->id])}}">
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
        }, 2000 );
        });
      </script>
</head>
@stop
