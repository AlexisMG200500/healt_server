@extends('plantilla')
@section('contenido')
<div class="right_col" role="main">
    <div class="control">
      <h1>MODIFICAR ANTECEDENTE</h1>
      <h4>Paciente: {{$paciente->nombre}} {{$paciente->apellido_paterno}} {{$paciente->apellido_materno}}</h4>
<form action = "{{route('guardar_cambios_antecedente')}}" method = "POST">
        {{csrf_field()}}
        <input type="hidden" name="id" value="{{$consulta->id}}">
      <div class="x_content">
           <!--tipo -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Tipo:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <select name="tipo" id="tipo" class="form-control">
                <option value="">Selecciona el tipo</option>
                @foreach(['alergia','enfermedad crónica','cirugía','medicamento actual','otro'] as $t)
                <option value="{{$t}}" @if(old('tipo', $consulta->tipo) == $t) selected @endif>{{$t}}</option>
                @endforeach
              </select>
              @if($errors->first('tipo'))
               <p class='text-danger'>{{$errors->first('tipo')}}</p>
              @endif
            </div>
          </div>
           <!--descripcion -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Descripcion:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <textarea name="descripcion" id="descripcion" class="form-control" maxlength="255" rows="3">{{old('descripcion', $consulta->descripcion)}}</textarea>
              @if($errors->first('descripcion'))
               <p class='text-danger'>{{$errors->first('descripcion')}}</p>
              @endif
            </div>
          </div>
          <!--Botones -->
           <div class="field item form-group">
              <label class="col-form-label col-md-5 col-sm-5 label-align"></label>
              <div class="col-md-5 col-sm-5 ">
                  <button type="submit" value="Guardar" class="btn btn-success ">Enviar</button>
                  <a href="{{route('antecedentes',['id_paciente'=>$paciente->id])}}" class="btn btn-danger">Cancelar</a>
              </div>
            </div>

      </div>
</form>
    </div>
</div>
@endsection
