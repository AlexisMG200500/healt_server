@extends('plantilla')
@section('contenido')
<div class="right_col" role="main">
    <div class="control">
      <h1>ALTA HORARIO</h1>
<form action = "{{route('guardar_horario')}}" method = "POST">
        {{csrf_field()}}
      <div class="x_content">
          <!--medico -->
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Médico:<span
             class="required">*</span>
            </label>
           <div class="col-md-5 col-sm-5">
             <input type="hidden" name="id_medico" value="{{$medico->id}}">
             <input type="text" value="{{$medico->nombre}} {{$medico->apellido_paterno}} {{$medico->apellido_materno}}" readonly='readonly' class="form-control">
             @if($errors->first('id_medico'))
              <p class='text-danger'>{{$errors->first('id_medico')}}</p>
             @endif
           </div>
          </div>
           <!--dia -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Día:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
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
           <!--hora inicio -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Hora inicio:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="time" name="hora_inicio" id="hora_inicio" value="{{old('hora_inicio')}}" class="form-control">
              @if($errors->first('hora_inicio'))
               <p class='text-danger'>{{$errors->first('hora_inicio')}}</p>
              @endif
            </div>
          </div>
           <!--hora fin -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Hora fin:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="time" name="hora_fin" id="hora_fin" value="{{old('hora_fin')}}" class="form-control">
              @if($errors->first('hora_fin'))
               <p class='text-danger'>{{$errors->first('hora_fin')}}</p>
              @endif
            </div>
          </div>
          <!--Botones -->
           <div class="field item form-group">
              <label class="col-form-label col-md-5 col-sm-5 label-align"></label>
              <div class="col-md-5 col-sm-5 ">
                  <button type="submit" value="Guardar" class="btn btn-success ">Enviar</button>
                  <a href="{{route('horarios',['id'=>$medico->id])}}" class="btn btn-danger">Cancelar</a>
              </div>
            </div>

      </div>
</form>
    </div>
</div>
@endsection
