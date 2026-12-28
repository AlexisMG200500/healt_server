@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Modificar Medico</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action="{{ route('cambio_medicos')}}" method="POST" enctype = 'multipart/form-data'>
            {{csrf_field()}}
            <div class="row">
              <div class="col-12 col-md-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave Medico</label>
                 @if($errors->first('id'))
                        <i class="text-danger"> {{$errors->first('id')}} </i>
                        @endif
                <input type="text" class="form-control" value="{{$consulta->id}}"  name="id" readonly="readonly">
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Nombre</label>
                    <input type="text" class="form-control" value="{{$consulta->nombre}}" name="nombre">
                  @if($errors->first('nombre'))
                        <p class="text-danger"> {{$errors->first('nombre')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Apellido Paterno</label>
                    <input type="text" class="form-control" value="{{$consulta->apellido_paterno}}" name="apellido_paterno">
                  @if($errors->first('apellido_paterno'))
                        <p class="text-danger"> {{$errors->first('apellido_paterno')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-12 col-md-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Apellido Materno</label>
                    <input type="text" class="form-control" value="{{$consulta->apellido_materno}}" name="apellido_materno">
                  @if($errors->first('apellido_materno'))
                    <p class="text-danger">{{$errors->first('apellido_materno')}}</p>
                  @endif
                </div>
              </div>
              <div class="col-12 col-md-2">
                <div class="form-group">
                  {{-- Se guarda en su cuenta de usuarios; la edad se calcula con esta fecha --}}
                  <label class="">Fecha de nacimiento</label>
                    <input type="date" class="form-control" value="{{old('fecha_nacimiento', $consulta->fecha_nacimiento)}}" name="fecha_nacimiento">
                  @if($errors->first('fecha_nacimiento'))
                    <p class="text-danger">{{$errors->first('fecha_nacimiento')}}</p>
                  @endif
                </div>
              </div>



            </div>

            <div class="row">

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Telefono</label>
                    <input type="text" class="form-control" value="{{$consulta->telefono}}" name="telefono">
                  @if($errors->first('telefono'))
                    <p class="text-danger">{{$errors->first('telefono')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Correo Electronico</label>
                    <input class="form-control" name="email" value="{{$consulta->email}}" type="email">
                  @if($errors->first('email'))
                    <p class="text-danger">{{$errors->first('email')}}</p>
                  @endif
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Contraseña</label>
                    <input class="form-control" name="password" type="password" value="{{$consulta->password}}">
                  @if($errors->first('password'))
                    <p class="text-danger">{{$errors->first('password')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-12 col-md-3">
                <div class="form-group">
                   @if($consulta->sexo=='F')
                        <div id="gender" class="btn-group" data-toggle="buttons">
                            <p>Masculino:
                                <input type="radio" class="flat" name="sexo" id="genderM" value="M"
                                    required />
                                Femenino:<input type="radio" class="flat" name="sexo" id="genderF" value="F" checked="" />
                            </p>
                        </div>
                        @else
                        <div id="gender" class="btn-group" data-toggle="buttons">
                            <p>Masculino:
                                <input type="radio" class="flat" name="sexo" id="genderM" value="M" checked=""
                                    required />
                                Femenino:<input type="radio" class="flat" name="sexo" id="genderF" value="F" />
                            </p>
                        </div>
                    @endif
                </div>
              </div>

            </div>

            {{-- Direccion: se busca o se elige en el mapa de Google --}}
            <div class="row">

                <div class="col-12 col-md-6">
                  <div class="form-group" style="position: relative;">
                    <label class="bmd-label-floating">Direccion de la clinica</label>
                        <input type="text" class="form-control" value="{{$consulta->direccion}}" name="direccion" id="direccion" autocomplete="off">
                        {{-- Aqui salen las sugerencias de Google al escribir --}}
                        <ul id="sugerencias" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; list-style: none; margin: 0; padding: 0; background: #fff; border: 1px solid #ccc; max-height: 220px; overflow-y: auto;"></ul>
                    @if($errors->first('direccion'))
                          <p class="text-danger"> {{$errors->first('direccion')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-12 col-md-3">
                  <div class="form-group">
                    <label class="bmd-label-floating">Numero Interior / Consultorio</label>
                        <input type="text" class="form-control" value="{{$consulta->numero_interior}}" name="numero_interior" id="numero_interior">
                    @if($errors->first('numero_interior'))
                      <p class="text-danger">{{$errors->first('numero_interior')}}</p>
                    @endif
                  </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-group">
                      <label class="bmd-label-floating">Municipio</label>
              <select name='id_municipio' id="id_municipio" class="custom-select">
                             <option value="{{$consulta->id_municipio}}">{{$consulta->m}}</option>
                             @foreach ($municipios as $m)
                             <option value="{{$m->id}}">{{$m->municipio}}</option>
                             @endforeach
                         </select>
                      @if($errors->first('id_municipio'))
                       <p class='text-danger'>{{$errors->first('id_municipio')}}</p>
                      @endif
                    </div>
                  </div>

                {{-- Mapa: clic o arrastrar el marcador cambia la direccion --}}
                <div class="col-12">
                  <p class="text-muted">Busca la dirección arriba o haz clic en el mapa / arrastra el marcador. El municipio se elige solo (lo puedes cambiar).</p>
                  <div id="mapa" style="width: 100%; height: 300px; margin-bottom: 15px;"></div>
                  <input type="hidden" name="latitud" id="latitud" value="{{$consulta->latitud}}">
                  <input type="hidden" name="longitud" id="longitud" value="{{$consulta->longitud}}">
                </div>
            </div>

            <div class="row">

                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">Especialidad</label>
                    <select name='id_especialidad' class="custom-select">
                             <option value="{{$consulta->id_especialidad}}">{{$consulta->especi}}</option>
                             @foreach ($especialidades as $especi)
                             <option value="{{$especi->id}}">{{$especi->especialidad}}</option>
                             @endforeach
                         </select>
                      @if($errors->first('id_especialidad'))
                       <p class='text-danger'>{{$errors->first('id_especialidad')}}</p>
                      @endif
                    </div>
                  </div>

                {{-- Los horarios se manejan por dia en la seccion "Horarios" --}}
                <div class="col-12 col-md-8">
                  <div class="form-group">
                    <label class="">Horarios de atención</label>
                    <p class="text-muted">Los horarios se registran por día en <a href="{{ route('horarios', $consulta->id) }}">Horarios</a>.</p>
                  </div>
                </div>
            </div>

            <div class="row">

                <div class="col-12 col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Cedula</label>
                        <input type="text" class="form-control" value="{{$consulta->cedula}}" name="cedula">
                    @if($errors->first('cedula'))
                          <p class="text-danger"> {{$errors->first('cedula')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-12 col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Precio de la consulta</label>
                        <input type="number" step="0.01" min="0" class="form-control" value="{{$consulta->precio_consulta}}" name="precio_consulta">
                    @if($errors->first('precio_consulta'))
                          <p class="text-danger"> {{$errors->first('precio_consulta')}} </p>
                          @endif
                  </div>
                </div>
            </div>

            <div class="row">

                <div class="col-12 col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Foto de perfil</label>
                    <img src="{{ asset('archivos/'. $consulta->foto)}}" height="150" style="max-width: 100%;">
                        @if($errors->first('foto'))
                        <p class="text-danger"> {{$errors->first('foto')}} </p>
                        @endif
                        <input type="file" name="foto" id="foto">
                  </div>
                </div>
            </div>


            {{-- <div class="col-12 col-md-4">
              <div class="form-group">
                <label class="bmd-label-floating">Estatus</label>
                <select class="form-control" name="idstatus" >
                  <option selected="selected" class="txtselect" value="{{old('idstatus')}}">Estatus de tu consulta</option>
                    @foreach($statuses as $stat)
                    <option value="{{$stat->idstatus}}">{{$stat->nombre}}</option>
                    @endforeach
                </select>
                @if($errors->first('idstatus'))
                    <p class="text-danger">{{$errors->first('idstatus')}}</p>
                  @endif
              </div>
            </div> --}}

            <button type="submit" class="btn btn-primary pull-right">Guardar medico</button>
            <a href="{{route('consulta_medicos')}}" class="btn btn-primary pull-right">Salir</a>
            <div class="clearfix"></div>
          </form>

          {{-- Mapa de Google: el código está en public/js/mapa.js --}}
          @include('partials.mapa_google')
        </div>
      </div>
    </div>

  </div>
</div>
@stop
