@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Modificar Medico</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action="{{ route('cambio_medicos')}}" method="POST" enctype = 'multipart/form-data'>
            {{csrf_field()}}
            <div class="row">
              <div class="col-md-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave Medico</label>
                 @if($errors->first('id'))
                        <i class="text-danger"> {{$errors->first('id')}} </i>
                        @endif
                <input type="text" class="form-control" value="{{$consulta->id}}"  name="id" readonly="readonly">
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Nombre</label>
                    <input type="text" class="form-control" value="{{$consulta->nombre}}" name="nombre">
                  @if($errors->first('nombre'))
                        <p class="text-danger"> {{$errors->first('nombre')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Apellido Paterno</label>
                    <input type="text" class="form-control" value="{{$consulta->apellido_paterno}}" name="apellido_paterno">
                  @if($errors->first('apellido_paterno'))
                        <p class="text-danger"> {{$errors->first('apellido_paterno')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Apellido Materno</label>
                    <input type="text" class="form-control" value="{{$consulta->apellido_materno}}" name="apellido_materno">
                  @if($errors->first('apellido_materno'))
                    <p class="text-danger">{{$errors->first('apellido_materno')}}</p>
                  @endif
                </div>
              </div>
              <div class="col-md-1">
                <div class="form-group">
                  <label class="bmd-label-floating">Edad</label>
                    <input type="text" class="form-control" value="{{$consulta->edad}}" name="edad">
                  @if($errors->first('edad'))
                    <p class="text-danger">{{$errors->first('edad')}}</p>
                  @endif
                </div>
              </div>



            </div>

            <div class="row">

              <div class="col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Telefono</label>
                    <input type="text" class="form-control" value="{{$consulta->telefono}}" name="telefono">
                  @if($errors->first('telefono'))
                    <p class="text-danger">{{$errors->first('telefono')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Correo Electronico</label>
                    <input class="form-control" name="email" value="{{$consulta->email}}" type="email">
                  @if($errors->first('email'))
                    <p class="text-danger">{{$errors->first('email')}}</p>
                  @endif
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Contraseña</label>
                    <input class="form-control" name="password" type="password" value="{{$consulta->password}}">
                  @if($errors->first('password'))
                    <p class="text-danger">{{$errors->first('password')}}</p>
                  @endif
                </div>
              </div>

              <div class="col-md-3">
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

            <div class="row">

                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Calle</label>
                        <input type="text" class="form-control" value="{{$consulta->calle}}" name="calle">
                    @if($errors->first('calle'))
                          <p class="text-danger"> {{$errors->first('calle')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Numero Exterior</label>
                        <input type="text" class="form-control" value="{{$consulta->numero_exterior}}" name="numero_exterior">
                    @if($errors->first('numero_exterior'))
                          <p class="text-danger"> {{$errors->first('numero_exterior')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Numero Interior</label>
                        <input type="text" class="form-control" value="{{$consulta->numero_interior}}" name="numero_interior">
                    @if($errors->first('numero_interior'))
                      <p class="text-danger">{{$errors->first('numero_interior')}}</p>
                    @endif
                  </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                      <label class="bmd-label-floating">Municipio</label>
              <select name='id_municipio' class="custom-select">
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

                  <div class="col-md-4">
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

            </div>

            <div class="row">

                <div class="col-md-5">
                  <div class="form-group">
                    <label class="bmd-label-floating">Colonia</label>
                        <input type="text" class="form-control" value="{{$consulta->colonia}}" name="colonia">

                    @if($errors->first('colonia'))
                          <p class="text-danger"> {{$errors->first('colonia')}} </p>
                          @endif
                  </div>
                </div>



                <div class="col-md-3">
                  <div class="form-group">
                    <label class="">Hora de entrada</label>
                        <input class="form-control" name="hora_entrada" type="time" value="{{$consulta->hora_entrada}}">
                    @if($errors->first('hora_entrada'))
                          <p class="text-danger"> {{$errors->first('hora_entrada')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="">Hora de salidad</label>
                    <input class="form-control" name="hora_salida" type="time" value="{{$consulta->hora_salida}}">
                    @if($errors->first('hora_salida'))
                      <p class="text-danger">{{$errors->first('hora_salida')}}</p>
                    @endif
                  </div>
                </div>
            </div>

            <div class="row">

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="bmd-label-floating">Localidad</label>
                        <input type="text" class="form-control" value="{{$consulta->localidad}}" name="localidad">
                    @if($errors->first('localidad'))
                          <p class="text-danger"> {{$errors->first('localidad')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="bmd-label-floating">Cedula</label>
                        <input type="text" class="form-control" value="{{$consulta->cedula}}" name="cedula">
                    @if($errors->first('cedula'))
                          <p class="text-danger"> {{$errors->first('cedula')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-md-3">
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

                <div class="col-md-6">
                  <div class="form-group">
                    <label class="bmd-label-floating">Direccion de la clinica</label>
                        <input type="text" class="form-control" value="{{$consulta->direccion_clinica}}" name="direccion_clinica">
                    @if($errors->first('direccion_clinica'))
                          <p class="text-danger"> {{$errors->first('direccion_clinica')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="bmd-label-floating">Latitud (opcional)</label>
                        <input type="text" class="form-control" value="{{$consulta->latitud}}" name="latitud">
                    @if($errors->first('latitud'))
                          <p class="text-danger"> {{$errors->first('latitud')}} </p>
                          @endif
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="bmd-label-floating">Longitud (opcional)</label>
                        <input type="text" class="form-control" value="{{$consulta->longitud}}" name="longitud">
                    @if($errors->first('longitud'))
                          <p class="text-danger"> {{$errors->first('longitud')}} </p>
                          @endif
                  </div>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4">
                  <div class="form-group">
                    <label class="bmd-label-floating">Foto de perfil</label>
                    <img src="{{ asset('archivos/'. $consulta->foto)}}" height="150" witd="150">
                        @if($errors->first('foto'))
                        <p class="text-danger"> {{$errors->first('foto')}} </p>
                        @endif
                        <input type="file" name="foto" id="foto">
                  </div>
                </div>
            </div>


            {{-- <div class="col-md-4">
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
        </div>
      </div>
    </div>

  </div>
</div>
@stop
