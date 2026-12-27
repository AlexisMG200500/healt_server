@extends('plantilla')
@section('contenido')
<div class="right_col" role="main">
    <div class="control">
      <h1>MODIFICA PREGUNTA</h1>
<form action = "{{route('guardar_cambios_pregunta')}}" method = "POST">
        {{csrf_field()}}
      <div class="x_content">
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Clave pregunta:<span
             class="required">*</span>
            </label>
           <div class="col-md-5 col-sm-5">
             <input type="text" name="id" id="id" value="{{$consulta->id}}"  readonly='readonly' class="form-control" placeholder="Introduce clave de la pregunta" tabindex="5">
             @if($errors->first('id'))
              <p class='text-danger'>{{$errors->first('id')}}</p>
             @endif
           </div>
          </div>
           <!--pregunta -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Pregunta:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="text" name="pregunta" id="pregunta" value="{{old('pregunta', $consulta->pregunta)}}" class="form-control" placeholder="" tabindex="5">
              @if($errors->first('pregunta'))
               <p class='text-danger'>{{$errors->first('pregunta')}}</p>
              @endif
            </div>
          </div>
           <!--orden -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Orden:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="number" name="orden" id="orden" value="{{old('orden', $consulta->orden)}}" class="form-control" placeholder="" tabindex="5">
              @if($errors->first('orden'))
               <p class='text-danger'>{{$errors->first('orden')}}</p>
              @endif
            </div>
          </div>
          <!--Botones -->
           <div class="field item form-group">
              <label class="col-form-label col-md-5 col-sm-5 label-align"></label>
              <div class="col-md-5 col-sm-5 ">
                  <button type="submit" value="Guardar" class="btn btn-success ">Enviar</button>
                  <a href="{{route('reporte_preguntas')}}"><button type="button" class="btn btn-danger">Cancelar</button></a>
              </div>
            </div>

      </div>
    </div>
</div>
</form>
@endsection
