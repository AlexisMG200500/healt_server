@extends('plantilla')

@section('contenido')
<?php 
        
        $sessionnombre = session('sessionnombre');
        ?>
<style>
    .imagen{
        margin-left: 310px;
    }
</style>
<div class="container-fluid">
  <div class="row">
    <div class="col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Alta consulta</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <!-- Mensajes -->
          @include('partials.mensajes')
          @if (count($errors) > 0)
            <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
            </div>
          @endif

          <!-- Paso 1: elegir la fecha para ver los horarios del médico -->
          <form action="{{route('consulta_alta',$consulta[0]->id)}}" method="GET">
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label class="">Fecha de consulta</label>
                  <input type="date" class="form-control" value="{{$fecha}}" name="fecha" required>
                </div>
              </div>
              <div class="col-md-4">
                <button type="submit" class="btn btn-info">Ver horarios</button>
              </div>
            </div>
          </form>

          <!-- Paso 2: datos de la consulta -->
          <form action="{{route('consulta_guardar')}}" method="POST" enctype = 'multipart/form-data'>
            {{csrf_field()}}
            <div class="col-md-4">
                  <div class="form-group">

                      <div class="imagen">
                        <img src="{{ asset('archivos/'. $consulta[0]->foto)}}" height="250" width="250">
                      </div>
                        
                  </div>
                </div>
            <div class="row">
                
              <div class="col-md-5">
                <div class="form-group">
                    
                 
                </div>
              </div>
              <?php $sessiontipou = session('sessiontipo'); ?>
                <div class="col-md-5">
                  <div class="form-group">
                    <label class="bmd-label-floating">Paciente:</label>
                    <?php $sessionidusuario = session('sessionidusuario'); ?>
                    @if(session('sessiontipo') == 'paciente')
                      {{-- el paciente que inicio sesion --}}
                      <input type="text" class="form-control" value="{{$sessionnombre}}" readonly="readonly">
                    @else
                      {{-- sin sesion de paciente: se elige de la lista --}}
                      <select class="custom-select" name="id_paciente" required>
                        <option selected="selected" value="">Selecciona un paciente</option>
                        @foreach($usuarios as $usuario)
                          <option value="{{$usuario->id}}">{{$usuario->nombre}} {{$usuario->apellido_paterno}} {{$usuario->apellido_materno}}</option>
                        @endforeach
                      </select>
                    @endif
                  </div>
                </div>



            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">Especialidad</label>
                        <select class="custom-select" name="id_especialidad" >
                            <option selected="selected" class="txtselect"value="{{$consulta[0]->id_especialidad}}">{{$consulta[0]->especialidad}}</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    
                    <div class="form-group">
                    <label class="bmd-label-floating">Médico</label>
                        <select class="custom-select" name="id_medico" >
                            <option selected="true" value="{{$consulta[0]->id}}">{{$consulta[0]->nombre}} {{$consulta[0]->apellido_paterno}} {{$consulta[0]->apellido_materno}}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <br>
                <div class="form-group">
                    <label class="bmd-label-floating">Telefono</label>
                        <input type="text" class="form-control" value="{{$consulta[0]->telefono}}" name="telefono" readonly="readonly">
                </div>
              </div>

            </div>

            <div class="row">

                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Direccion</label>
                        <input type="text" class="form-control" value="{{$consulta[0]->direccion}} {{$consulta[0]->numero_interior}}" name="direccion" readonly="readonly">
                        @if($errors->first('direccion'))
                          <p class="text-danger"> {{$errors->first('direccion')}} </p>
                          @endif
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                  <label class="">Fecha elegida</label>
                  <input type="date" class="form-control" value="{{$fecha}}" name="fecha_consulta" readonly="readonly">
                  @if($errors->first('fecha_consulta'))
                    <p class="text-danger">{{$errors->first('fecha_consulta')}}</p>
                  @endif
                    
                  </div>
                </div>

              <div class="col-md-4">
                <div class="form-group">
                <label class="bmd-label-floating">Seleccione la hora.</label>
                  <select class="custom-select" name="hora_consulta" required>
      <option selected="selected" class="txtselect" value="">Selecciona una hora</option>
      {{-- las horas salen de horarios_medico del médico (bloques de 1 hora) --}}
      @foreach($horarios as $h)
        @if($h['ocupado'])
          <option value="{{$h['hora']}}" disabled>Horario Ocupado ({{$h['texto']}})</option>
        @else
          <option value="{{$h['hora']}}">{{$h['texto']}}</option>
        @endif
      @endforeach
    </select>
                  @if($fecha && count($horarios) == 0)
                    <p class="text-danger">El médico no atiende ese día, elige otra fecha.</p>
                  @endif
                  @if($fecha == null)
                    <p class="text-info">Primero elige la fecha y presiona "Ver horarios".</p>
                  @endif
                </div>
              </div>
        </div>
                <div class="row">
              <div class="col-md-12">
                <div class="form-group">
  <label>Motivo de la consulta</label>
  <div class="form-group">
    <label class="bmd-label-floating">Comentanos algunos de tus sintomas</label>
    <textarea class="form-control" rows="3" name="motivo" id="motivo">{{ old('motivo') }}</textarea>
    @if($errors->first('motivo'))
      <p class="text-danger">{{ $errors->first('motivo') }}</p>
    @endif
  </div>
</div>
              </div>
            </div>    
                
                
            

            <button type="submit" class="btn btn-primary pull-right">Guardar consulta</button>
            <a href="{{route('consulta_medicos')}}">
              <button type="button" class="btn btn-primary pull-right">Salir</button>
            </a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>

@stop
