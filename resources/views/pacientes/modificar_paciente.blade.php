@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Alta Paciente</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action="{{ route ('guardar_cambios_paciente')}}" method="POST" enctype = 'multipart/form-data'>
            {{csrf_field()}}
            <div class="row">
              <div class="col-md-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave paciente</label>
                  <input type="text" class="form-control" value="{{$consulta->id}}" name="id" readonly="readonly">
                </div>
              </div>

            </div>

              <div class="row">

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Nombre</label>
                  <input type="text" class="form-control" value="{{$consulta->nombre}}" name="nombre" readonly="readonly">
                  @if($errors->first('nombre'))
                        <p class="text-danger"> {{$errors->first('nombre')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Apellido Paterno</label>
                  <input type="text" class="form-control" value="{{$consulta->apellido_paterno}}" name="apellido_paterno" readonly="readonly">
                  @if($errors->first('apellido_paterno'))
                        <p class="text-danger"> {{$errors->first('apellido_paterno')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Apellido Materno</label>
                  <input type="text" class="form-control" value="{{$consulta->apellido_materno}}" name="apellido_materno" readonly="readonly">
                  @if($errors->first('apellido_materno'))
                    <p class="text-danger">{{$errors->first('apellido_materno')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label">Fecha de nacimiento</label>
                  <input type="date" class="form-control" value="{{$consulta->fecha_nacimiento}}" id="fecha_nacimiento" name="fecha_nacimiento" readonly="readonly">
                  @if($errors->first('fecha_nacimiento'))
                    <p class="text-danger">{{$errors->first('fecha_nacimiento')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Edad</label>
                  {{-- La edad se calcula con la fecha de nacimiento (solo se muestra) --}}
                  <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($consulta->fecha_nacimiento)->age }}" id="edad" readonly="readonly">
                </div>
              </div>
            </div>

            <div class="row">

              <div class="col-md-3">
                <div class="form-group">
                  <label class="">Sexo</label>
                  <div>
                  @if($consulta->sexo=='F')
                      <input type="radio" id="sexo1" name="sexo"  value = "M"> Masculino
                      <input type="radio" id="sexo2" name="sexo"  value = "F" checked=""> Femenino
                  @else
                      <input type="radio" id="sexo1" name="sexo"  value = "M" checked=""> Masculino
                      <input type="radio" id="sexo2" name="sexo"  value = "F"> Femenino
                  @endif
                    </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Tipo de Sangre</label>
                  {{-- Los tipos de sangre salen de la tabla tipos_sangre --}}
                  <select class="custom-select" name="id_tipo_sangre">
                    @foreach ($tipos_sangre as $ts)
                      <option value="{{$ts->id}}" {{ $consulta->id_tipo_sangre == $ts->id ? 'selected' : '' }}>{{$ts->tipo}}</option>
                    @endforeach
                  </select>
                  @if($errors->first('id_tipo_sangre'))
                    <p class="text-danger">{{$errors->first('id_tipo_sangre')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Seleccione su municipio</label>
                  <select class="custom-select" name="id_municipio">
                    <option value="{{$consulta->id_municipio}}">{{$consulta->m}}</option>
                             @foreach ($municipios as $m)
                             <option value="{{$m->id}}">{{$m->municipio}}</option>
                             @endforeach
                    
                  </select>
                </div>
              </div>

            </div>

            <div class="row">

                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Telefono</label>
                    <input type="text" class="form-control" value="{{$consulta->telefono}}" name="telefono">
                    @if($errors->first('telefono'))
                          <p class="text-danger"> {{$errors->first('telefono')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Correo electronico</label>
                    <input type="text" class="form-control" value="{{$consulta->email}}" name="email">
                    @if($errors->first('email'))
                          <p class="text-danger"> {{$errors->first('email')}} </p>
                          @endif
                  </div>
                  
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Contraseña</label>
                    <input class="form-control" type="password" value="{{$consulta->password}}" name="password">
                    @if($errors->first('password'))
                          <p class="text-danger"> {{$errors->first('password')}} </p>
                          @endif
                  </div>
                  
                </div>
            </div>
            


            <button type="submit" class="btn btn-primary pull-right">Guardar paciente</button>
            <a href="{{route('consulta_usuarios')}}"
              <button type="submit" class="btn btn-primary pull-right">Salir</button>
            </a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>


<script src="{{ URL::asset ('js/edad.js') }}"></script>

@stop
