@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-10 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Modificar Consulta</h4>
          <p class="card-category">Modifica tus datos.</p>
        </div>
        <div class="card-body">
          <form action="{{route('consulta_modificada')}}" method="POST">
            {{csrf_field()}}
            {{method_field('PUT')}}
            <?php $sessiontipou = session('sessiontipo'); ?>
          
            <div class="row">
              <div class="col-md-5">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave consulta</label>
                  <input type="text" name="id" class="form-control" id="id" value="{{$consulta[0]->id}}" readonly="readonly">

                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                  <label class="bmd-label-floating">Paciente</label>
                  <input type="text" name="paciente" class="form-control" id="paciente" value="{{$consulta[0]->paciente_nombre}} {{$consulta[0]->paciente_apellido_paterno}} {{$consulta[0]->paciente_apellido_materno}}" readonly="readonly">

                </div>
              </div>
              
              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Área de especialización</label>
                  {{-- la especialidad sale del médico (medicos.id_especialidad) --}}
                  <input type="text" class="form-control" value="{{$consulta[0]->especialidad}}" readonly="readonly">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Médico</label>
                  <select class="form-control" name="id_medico">
                    <option selected="selected" value="{{$consulta[0]->id_medico}}" class="txtselect">{{$consulta[0]->nombre}} {{$consulta[0]->apellido_paterno}} {{$consulta[0]->apellido_materno}}</option>
                      @foreach($medicos as $medico)
                      <option value="{{$medico->id}}">{{$medico->nombre}} {{$medico->apellido_paterno}} {{$medico->apellido_materno}}</option>
                      @endforeach
                  </select>
                </div>
              </div>

            </div>

            <div class="row">
              <div class="col-md-5">
                <div class="form-group">
                  <label class="">Fecha de consulta</label>
                  <input type="text" name="fecha" class="form-control" id="fecha" value="{{$consulta[0]->fecha}}">
                  @if($errors->first('fecha'))
                    <p class="text-danger">{{$errors->first('fecha')}}</p>
                  @endif
                </div>
              </div>

             

              <div class="col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Peso (kg)</label>
                  <input type="text" class="form-control" name="peso" id="peso" value="{{$consulta[0]->peso}}">
                   @if($errors->first('peso'))
                    <p class="text-danger">{{$errors->first('peso')}}</p>
                  @endif
                </div>
              </div>

            </div>

            <!-- Signos vitales (los captura el médico) -->
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Talla (m)</label>
                  <input type="text" class="form-control" name="talla" id="talla" value="{{$consulta[0]->talla}}">
                  @if($errors->first('talla'))
                    <p class="text-danger">{{$errors->first('talla')}}</p>
                  @endif
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Temperatura (°C)</label>
                  <input type="text" class="form-control" name="temperatura" id="temperatura" value="{{$consulta[0]->temperatura}}">
                  @if($errors->first('temperatura'))
                    <p class="text-danger">{{$errors->first('temperatura')}}</p>
                  @endif
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Presión (ej. 120/80)</label>
                  <input type="text" class="form-control" name="presion" id="presion" value="{{$consulta[0]->presion}}">
                  @if($errors->first('presion'))
                    <p class="text-danger">{{$errors->first('presion')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label>Motivo (síntomas del paciente)</label>
                  <textarea class="form-control" rows="3" readonly="readonly">{{$consulta[0]->motivo}}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label>Diagnóstico</label>
                  <textarea class="form-control" rows="3" id="diagnostico" name="diagnostico">{{$consulta[0]->diagnostico}}</textarea>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label>Observaciones</label>
                  <div class="form-group">
                    <label class="bmd-label-floating"> Observaciones del médico</label>
                <textarea class="form-control" rows="3" id="observaciones" name="observaciones" >{{$consulta[0]->observaciones}}</textarea>
                  </div>
                </div>
              </div>
            </div>
          
          
            <div class="col-md-4">
              <div class="form-group">
                <label class="bmd-label-floating">Estatus</label>
                <select class="form-control" name="id_status">
                    <option selected="selected" class="txtselect" value="{{$consulta[0]->id_status}}">{{$consulta[0]->status}}</option>
                        @foreach($status as $stat)
                            <option value="{{$stat->id}}">{{$stat->status}}</option>
                        @endforeach
                </select>
              </div>
            </div>
            <input type="submit" value="Guardar datos" class="btn btn-primary pull-right" tabindex="7"
                title="Guardar datos ingresados">
                <a href="{{route('reporte_consultas')}}" class="btn btn-primary pull-right">Salir</a>
            <div class="clearfix"></div>
          </form>

          {{-- va fuera del form de arriba porque no se pueden anidar formularios --}}
          @include('archivos.lista')
        </div>
      </div>
    </div>

  </div>
</div>
@stop
