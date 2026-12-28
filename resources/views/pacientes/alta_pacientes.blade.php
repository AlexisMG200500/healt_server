@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Alta Paciente</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action="{{ route ('guardar_pacientes')}}" method="POST" enctype = 'multipart/form-data'>
            {{csrf_field()}}
            <div class="row">
              <div class="col-12 col-md-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave paciente</label>
                  <input type="text" class="form-control" value="{{$idesigue}}"   name="idusuario" disabled>
                </div>
              </div>

            </div>

              <div class="row">

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Nombre</label>
                  <input type="text" class="form-control" value="{{old('nombre')}}" name="nombre">
                  @if($errors->first('nombre'))
                        <p class="text-danger"> {{$errors->first('nombre')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Apellido Paterno</label>
                  <input type="text" class="form-control" value="{{old('apellido_paterno')}}" name="apellido_paterno">
                  @if($errors->first('apellido_paterno'))
                        <p class="text-danger"> {{$errors->first('apellido_paterno')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Apellido Materno</label>
                  <input type="text" class="form-control" value="{{old('apellido_materno')}}" name="apellido_materno">
                  @if($errors->first('apellido_materno'))
                    <p class="text-danger">{{$errors->first('apellido_materno')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label">Fecha de nacimiento</label>
                  <input type="date" class="form-control" value="{{old('fecha_nacimiento')}}" id="fecha_nacimiento" name="fecha_nacimiento">
                  @if($errors->first('fecha_nacimiento'))
                    <p class="text-danger">{{$errors->first('fecha_nacimiento')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Edad</label>
                  {{-- La edad solo se muestra (se calcula con la fecha de nacimiento, no se guarda) --}}
                  <input type="text" class="form-control" id="edad" readonly="readonly">
                </div>
              </div>
            </div>

            <div class="row">

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="">Sexo</label>
                  <div>
                      <input type="radio" id="sexo1" name="sexo"  value = "M" checked=""> Masculino
                      <input type="radio" id="sexo2" name="sexo"  value = "F"> Femenino
                    </div>
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Tipo de sangre</label>
                  {{-- Los tipos de sangre salen de la tabla tipos_sangre --}}
                  <select class="custom-select" name="id_tipo_sangre">
                    <option selected="selected" class="txtselect" value=""> Selecciona un tipo de sangre</option>
                    @foreach ($tipos_sangre as $ts)
                      <option class="txtselect" value="{{$ts->id}}" {{ old('id_tipo_sangre') == $ts->id ? 'selected' : '' }}>{{$ts->tipo}}</option>
                    @endforeach
                  </select>
                  @if($errors->first('id_tipo_sangre'))
                    <p class="text-danger">{{$errors->first('id_tipo_sangre')}}</p>
                  @endif

                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Seleccione su municipio</label>
                  <select class="custom-select" name="id_municipio">
                    <option selected="selected" class="txtselect" value=""> Selecciona un municipio</option>
                      @foreach ($municipios as $mun)
                        <option value="{{$mun->id}}">{{$mun->municipio}}</option>
                      @endforeach
                  </select>
                </div>
              </div>

            </div>

            <div class="row">

                <div class="col-12 col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Telefono</label>
                    <input type="text" class="form-control" value="{{old('telefono')}}" name="telefono">
                    @if($errors->first('telefono'))
                          <p class="text-danger"> {{$errors->first('telefono')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-12 col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Correo electronico</label>
                    <input type="text" class="form-control" value="{{old('email')}}" name="email">
                    @if($errors->first('email'))
                          <p class="text-danger"> {{$errors->first('email')}} </p>
                          @endif
                  </div>
                  
                </div>

                <div class="col-12 col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Contraseña</label>
                    <input class="form-control" type="password" value="{{old('password')}}" name="password">
                    @if($errors->first('password'))
                          <p class="text-danger"> {{$errors->first('password')}} </p>
                          @endif
                  </div>
                  
                </div>
            </div>

            {{-- Domicilio con el mapa de Google --}}
            <div class="row">
              <div class="col-12">
                <div class="form-group" style="position: relative;">
                  <label class="bmd-label">Domicilio (escríbelo y elige una sugerencia, o marca en el mapa)</label>
                  <input type="text" class="form-control" value="{{old('direccion')}}" name="direccion" id="direccion" autocomplete="off">
                  <ul id="sugerencias" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; list-style: none; margin: 0; padding: 0; background: #fff; border: 1px solid #ccc; max-height: 220px; overflow-y: auto;"></ul>
                  @if($errors->first('direccion'))
                    <p class="text-danger">{{$errors->first('direccion')}}</p>
                  @endif
                </div>
              </div>
              <div class="col-12">
                <p>Ubicación (haz clic en el mapa o arrastra el marcador)</p>
                <div id="mapa" style="width: 100%; height: 300px; margin-bottom: 10px;"></div>
                <input type="hidden" name="latitud" id="latitud" value="{{old('latitud')}}">
                <input type="hidden" name="longitud" id="longitud" value="{{old('longitud')}}">
              </div>
            </div>

            <button type="submit" class="btn btn-primary pull-right">Guardar paciente</button>
            <a href="{{route('consulta_usuarios')}}">
              <button type="button" class="btn btn-primary pull-right">Salir</button>
            </a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>


<script src="{{ URL::asset ('js/edad.js') }}"></script>
{{-- Mapa de Google: el código está en public/js/mapa.js --}}
@include('partials.mapa_google')

@stop
