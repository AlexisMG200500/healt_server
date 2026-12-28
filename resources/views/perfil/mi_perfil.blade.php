@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Mi perfil</h4>
          <p class="card-category">Revisa y actualiza tus datos</p>
        </div>
        <div class="card-body">
          @include('partials.mensajes')

          {{-- Accesos rapidos solo para el paciente --}}
          @if(session('sessiontipo') == 'paciente')
          <div class="row mb-3">
            <div class="col-12">
              <a href="{{route('reporte_consultas')}}" class="btn btn-info btn-sm">Mis consultas</a>
              <a href="{{route('reporte_recetas')}}" class="btn btn-info btn-sm">Mis recetas</a>
              <a href="{{route('antecedentes',['id_paciente'=>$usuario->id])}}" class="btn btn-info btn-sm">Mi historial clínico</a>
            </div>
          </div>
          @endif

          <form action="{{ route ('guardar_mi_perfil')}}" method="POST">
            {{csrf_field()}}

            <div class="row">
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label">Nombre</label>
                  <input type="text" class="form-control" value="{{old('nombre', $usuario->nombre)}}" name="nombre">
                  @if($errors->first('nombre'))
                    <p class="text-danger">{{$errors->first('nombre')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label">Apellido Paterno</label>
                  <input type="text" class="form-control" value="{{old('apellido_paterno', $usuario->apellido_paterno)}}" name="apellido_paterno">
                  @if($errors->first('apellido_paterno'))
                    <p class="text-danger">{{$errors->first('apellido_paterno')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label">Apellido Materno</label>
                  <input type="text" class="form-control" value="{{old('apellido_materno', $usuario->apellido_materno)}}" name="apellido_materno">
                  @if($errors->first('apellido_materno'))
                    <p class="text-danger">{{$errors->first('apellido_materno')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="">Sexo</label>
                  <div>
                  @if(old('sexo', $usuario->sexo) == 'F')
                      <input type="radio" id="sexo1" name="sexo" value="M"> Masculino
                      <input type="radio" id="sexo2" name="sexo" value="F" checked=""> Femenino
                  @else
                      <input type="radio" id="sexo1" name="sexo" value="M" checked=""> Masculino
                      <input type="radio" id="sexo2" name="sexo" value="F"> Femenino
                  @endif
                  </div>
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label">Fecha de nacimiento</label>
                  <input type="date" class="form-control" value="{{old('fecha_nacimiento', $usuario->fecha_nacimiento)}}" id="fecha_nacimiento" name="fecha_nacimiento">
                  @if($errors->first('fecha_nacimiento'))
                    <p class="text-danger">{{$errors->first('fecha_nacimiento')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-2">
                <div class="form-group">
                  <label class="bmd-label">Edad</label>
                  {{-- La edad se calcula con la fecha de nacimiento (solo se muestra) --}}
                  <input type="text" class="form-control" value="{{ $usuario->fecha_nacimiento ? \Carbon\Carbon::parse($usuario->fecha_nacimiento)->age : '' }}" id="edad" readonly="readonly">
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label">Tipo de sangre</label>
                  {{-- Los tipos de sangre salen de la tabla tipos_sangre --}}
                  <select class="custom-select" name="id_tipo_sangre">
                    <option value="">Selecciona un tipo de sangre</option>
                    @foreach ($tipos_sangre as $ts)
                      <option value="{{$ts->id}}" {{ old('id_tipo_sangre', $usuario->id_tipo_sangre) == $ts->id ? 'selected' : '' }}>{{$ts->tipo}}</option>
                    @endforeach
                  </select>
                  @if($errors->first('id_tipo_sangre'))
                    <p class="text-danger">{{$errors->first('id_tipo_sangre')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label">Telefono</label>
                  <input type="text" class="form-control" value="{{old('telefono', $usuario->telefono)}}" name="telefono">
                  @if($errors->first('telefono'))
                    <p class="text-danger">{{$errors->first('telefono')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label">Correo electronico</label>
                  <input type="text" class="form-control" value="{{old('email', $usuario->email)}}" name="email">
                  @if($errors->first('email'))
                    <p class="text-danger">{{$errors->first('email')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label">Nueva contraseña (déjala vacía para no cambiarla)</label>
                  <input class="form-control" type="password" value="" name="password" autocomplete="new-password">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label">Municipio</label>
                  <select class="custom-select" name="id_municipio">
                    <option value="">Selecciona un municipio</option>
                    @foreach ($municipios as $mun)
                      <option value="{{$mun->id}}" {{ old('id_municipio', $usuario->id_municipio) == $mun->id ? 'selected' : '' }}>{{$mun->municipio}}</option>
                    @endforeach
                  </select>
                  @if($errors->first('id_municipio'))
                    <p class="text-danger">{{$errors->first('id_municipio')}}</p>
                  @endif
                </div>
              </div>

              {{-- Domicilio con el mapa de Google --}}
              <div class="col-12 col-md-8">
                <div class="form-group" style="position: relative;">
                  <label class="bmd-label">Domicilio (escríbelo y elige una sugerencia, o marca en el mapa)</label>
                  <input type="text" class="form-control" value="{{old('direccion', $usuario->direccion)}}" name="direccion" id="direccion" autocomplete="off">
                  <ul id="sugerencias" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; list-style: none; margin: 0; padding: 0; background: #fff; border: 1px solid #ccc; max-height: 220px; overflow-y: auto;"></ul>
                  @if($errors->first('direccion'))
                    <p class="text-danger">{{$errors->first('direccion')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12">
                <p>Ubicación (haz clic en el mapa o arrastra el marcador)</p>
                <div id="mapa" style="width: 100%; height: 300px; margin-bottom: 10px;"></div>
                <input type="hidden" name="latitud" id="latitud" value="{{old('latitud', $usuario->latitud)}}">
                <input type="hidden" name="longitud" id="longitud" value="{{old('longitud', $usuario->longitud)}}">
              </div>
            </div>

            <button type="submit" class="btn btn-primary pull-right">Guardar cambios</button>
            <a href="{{route('principal')}}" class="btn btn-primary pull-right">Salir</a>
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
