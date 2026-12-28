@extends('plantilla')
@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Alta de Horario</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action = "{{route('guardar_horario')}}" method = "POST">
            {{csrf_field()}}
            <div class="row">
              <!--medico -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Médico</label>
                  <input type="hidden" name="id_medico" value="{{$medico->id}}">
                  <input type="text" value="{{$medico->nombre}} {{$medico->apellido_paterno}} {{$medico->apellido_materno}}" readonly='readonly' class="form-control">
                  @if($errors->first('id_medico'))
                   <p class='text-danger'>{{$errors->first('id_medico')}}</p>
                  @endif
                </div>
              </div>
              <!--dia -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label">Día *</label>
                  <select name="dia_semana" class="form-control">
                    @foreach($dias as $numero => $dia)
                      <option value="{{$numero}}" @if(old('dia_semana') == $numero) selected @endif>{{$dia}}</option>
                    @endforeach
                  </select>
                  @if($errors->first('dia_semana'))
                   <p class='text-danger'>{{$errors->first('dia_semana')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <div class="row">
              <!--hora inicio -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-static">Hora inicio *</label>
                  <input type="time" name="hora_inicio" id="hora_inicio" value="{{old('hora_inicio')}}" class="form-control">
                  @if($errors->first('hora_inicio'))
                   <p class='text-danger'>{{$errors->first('hora_inicio')}}</p>
                  @endif
                </div>
              </div>
              <!--hora fin -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-static">Hora fin *</label>
                  <input type="time" name="hora_fin" id="hora_fin" value="{{old('hora_fin')}}" class="form-control">
                  @if($errors->first('hora_fin'))
                   <p class='text-danger'>{{$errors->first('hora_fin')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <!--Botones -->
            <button type="submit" value="Guardar" class="btn btn-primary pull-right">Guardar horario</button>
            <a href="{{route('horarios',['id'=>$medico->id])}}" class="btn btn-primary pull-right">Salir</a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
