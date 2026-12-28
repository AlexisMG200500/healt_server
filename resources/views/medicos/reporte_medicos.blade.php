@extends('plantilla')

@section('contenido')
<style>
  table th{
    text-align:center;
  }
  table tr{
    text-align:center;
  }
  



  .field {
    display:flex;
    position:realtive;
    margin:1em auto;
    width:70%;
    flex-direction:row;
    box-shadow:
    1px 1px 0 rgb(22, 160, 133),
    2px 2px 0 rgb(22, 160, 133),
    3px 3px 0 rgb(22, 160, 133),
    4px 4px 0 rgb(22, 160, 133),
    5px 5px 0 rgb(22, 160, 133),
    6px 6px 0 rgb(22, 160, 133),
    7px 7px 0 rgb(22, 160, 133)
    ;
  }

  .field>input[type=text],
  .field>button {
    display:block;
    font:1.2em 'Montserrat Alternates';
  }

  .field>input[type=text] {
    flex:1;
    padding:0.6em;
    border:0.2em solid rgb(26, 188, 156);
  }

  .field>button {
    padding:0.6em 0.8em;
    background-color:rgb(26, 188, 156);
    color:white;
    border:none;
  }
    
</style>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Médicos y Consultorios ¡Encuentra la mejor opción para tu consulta!</h4>
        </div>
        

        <div>
          {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
          <a href="{{route('medicos_export')}}">
            <img src="{{ asset('excel.png') }}" width="55" height="55" style="float: right"/>
          </a>
          <a href="{{route('medicos_pdf')}}">
            <img src="{{ asset('pdf.png') }}" width="55" height="55" style="float: right"/>
          </a>
          <a href="{{route('alta_medicos')}}">
            <button type="submit" class="btn btn-primary pull-right">Nuevo medico</button>
          </a>
          @endif
        </div>
        <div>

        
        <form action="{{route('consulta_medicos')}}" method="GET">
          <div class="field" id="searchform">
                  <input type="text" id="searchterm" name="criterio" placeholder="Busca por nombre, dirección o municipio" />
                  <button type="submit" id="search">Buscar!</button>
          </div>

        </form>    
                

                <script class="cssdeck" src="//cdnjs.cloudflare.com/ajax/libs/jquery/1.8.0/jquery.min.js"></script>


                </div>
        {{-- Guardar --}}
        @include('partials.mensajes')

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <th>Foto</th>
                <th>Nombre</th>
                <th>Municipio</th>
                <th>Dirección</th>
                <th>Telefono</th>
                <th>Horario</th>             
                <th>Precio consulta</th>
                <th>Especialidad</th>
                <th>Operaciones</th>
              </thead>

              <tbody>
                 @php $dias = [1=>'Lun', 2=>'Mar', 3=>'Mié', 4=>'Jue', 5=>'Vie', 6=>'Sáb', 7=>'Dom']; @endphp
                 @foreach($medicos as $medico)
                  <tr>
                        <td> <img src="{{ asset('archivos/'. $medico->foto)}}" height="70" witd="70">

                            </td>
                        <td>{{$medico->apellido_paterno}} {{$medico->apellido_materno}} {{$medico->nombre}}</td>
                        <td>{{$medico->municipio}}</td>
                        <td>{{$medico->direccion}} {{$medico->numero_interior}}</td>
                        <td>{{$medico->telefono}}</td>
                        <td>
                    {{-- Horarios por dia (tabla horarios_medico) --}}
                    @foreach(($horarios[$medico->id] ?? []) as $h)
                      {{ $dias[$h->dia_semana] ?? '' }} {{ substr($h->hora_inicio,0,5) }}-{{ substr($h->hora_fin,0,5) }}<br>
                    @endforeach
                    {{-- Ver horarios solo si el medico esta activo --}}
                    @if($medico->deleted_at == null)
                    {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                      <a href="{{ route('horarios', $medico->id) }}">Ver horarios</a>
                    @endif
                    @endif
                        </td>
                        <td>${{$medico->precio_consulta}}</td>
                        <td>{{$medico->especialidad}}</td>


                    <td>
                            {{-- Activo (deleted_at vacio): Crear cita, Modificar, Descargar foto y Desactivar --}}
                            @if($medico->deleted_at == null)
                             {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','paciente']))
                             <a href="{{route('consulta_alta',$medico->id)}}">
                                <button type="button"  class="btn btn-info btn-sm">Crear cita</button>
                            </a>
                             @endif
                            {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                            <a href="{{route('modificar_medicos',$medico->id)}}">
                                <button type="button" class="btn btn-primary btn-sm">Modificar</button>
                            </a>
                            @endif
                            @if($medico->foto)
                            <a href="{{route('descarga_imagen',$medico->foto)}}">
                                <button type="button" class="btn btn-secondary btn-sm">Descargar foto</button>
                            </a>
                            @endif
                            {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                            <a href="{{route('desactivar_medicos',$medico->id)}}">
                                <button type="button" class="btn btn-warning btn-sm">Desactivar</button>
                            </a>
                            @endif
                            {{-- Desactivado (deleted_at con fecha): solo Activar y Borrar --}}
                            @else
                            {{-- Roles --}} @if(session('sessiontipo') == 'administrador')
                            <a href="{{route('activar_medicos',$medico->id)}}">
                                <button type="button" class="btn btn-success btn-sm">Activar</button>
                            </a>
                            <a href="{{route('eliminar_medicos',$medico->id)}}">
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
@stop
