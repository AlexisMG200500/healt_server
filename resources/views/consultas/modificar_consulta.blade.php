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
                  <input type="text" name="paciente" class="form-control" id="paciente" value="{{$consulta[0]->paciente}}" readonly="readonly">

                </div>
              </div>
              
              <div class="col-md-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Área de especialización</label>
                  <select class="form-control" name="id_especialidad">
                     <option selected="selected" class="txtselect" value="{{$consulta[0]->id_especialidad}}">{{$consulta[0]->especialidad}}</option>
                        @foreach($especialidades as $esp)
                          <option value="{{$esp->id}}">{{$esp->especialidad}}</option>
                        @endforeach
                  </select>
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
                  <label class="bmd-label-floating">Peso aprox</label>
                  <input type="text" class="form-control" name="peso" id="peso" value="{{$consulta[0]->peso}}">
                   @if($errors->first('peso'))
                    <p class="text-danger">{{$errors->first('peso')}}</p>
                  @endif
                </div>
              </div>

            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label>Observaciones</label>
                  <div class="form-group">
                    <label class="bmd-label-floating"> Comentanos algunos de tus sintomas</label>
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
        </div>
      </div>
    </div>

  </div>
</div>
@stop
