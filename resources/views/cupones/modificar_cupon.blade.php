@extends('plantilla')
@section('contenido')
<div class="right_col" role="main">
    <div class="control">
      <h1>MODIFICAR CUPÓN</h1>
<form action = "{{route('guardar_cambios_cupon')}}" method = "POST">
        {{csrf_field()}}
      <div class="x_content">
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Clave cupón:<span
             class="required">*</span>
            </label>
           <div class="col-md-5 col-sm-5">
             <input type="text" name="id" id="id" value="{{$consulta->id}}"  readonly='readonly' class="form-control" tabindex="5">
             @if($errors->first('id'))
              <p class='text-danger'>{{$errors->first('id')}}</p>
             @endif
           </div>
          </div>
           <!--codigo -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Código:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="text" name="codigo" id="codigo" value="{{old('codigo', $consulta->codigo)}}" class="form-control" placeholder="Ejemplo: SALUD011" tabindex="5">
              @if($errors->first('codigo'))
               <p class='text-danger'>{{$errors->first('codigo')}}</p>
              @endif
            </div>
          </div>
           <!--porcentaje -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Porcentaje de descuento:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="number" step="0.01" name="porcentaje" id="porcentaje" value="{{old('porcentaje', $consulta->porcentaje)}}" class="form-control" placeholder="De 1 a 100" tabindex="5">
              @if($errors->first('porcentaje'))
               <p class='text-danger'>{{$errors->first('porcentaje')}}</p>
              @endif
            </div>
          </div>
           <!--descripcion -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Descripción:</label>
            <div class="col-md-5 col-sm-5">
              <input type="text" name="descripcion" id="descripcion" value="{{old('descripcion', $consulta->descripcion)}}" class="form-control" tabindex="5">
              @if($errors->first('descripcion'))
               <p class='text-danger'>{{$errors->first('descripcion')}}</p>
              @endif
            </div>
          </div>
           <!--fecha vencimiento -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Fecha de vencimiento:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" value="{{old('fecha_vencimiento', $consulta->fecha_vencimiento)}}" class="form-control" tabindex="5">
              @if($errors->first('fecha_vencimiento'))
               <p class='text-danger'>{{$errors->first('fecha_vencimiento')}}</p>
              @endif
            </div>
          </div>
           <!--paciente -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Paciente:</label>
            <div class="col-md-5 col-sm-5">
              <select name="id_usuario" id="id_usuario" class="form-control">
                <option value="">Sin paciente (cualquiera)</option>
                @foreach($usuarios as $u)
                <option value="{{$u->id}}" @if(old('id_usuario', $consulta->id_usuario) == $u->id) selected @endif>{{$u->nombre}} {{$u->apellido_paterno}} {{$u->apellido_materno}}</option>
                @endforeach
              </select>
              @if($errors->first('id_usuario'))
               <p class='text-danger'>{{$errors->first('id_usuario')}}</p>
              @endif
            </div>
          </div>
           <!--consulta -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Consulta donde se usó:</label>
            <div class="col-md-5 col-sm-5">
              <select name="id_consulta" id="id_consulta" class="form-control">
                <option value="">Ninguna</option>
                @foreach($consultas as $co)
                <option value="{{$co->id}}" @if(old('id_consulta', $consulta->id_consulta) == $co->id) selected @endif>Consulta {{$co->id}} - {{$co->fecha}}</option>
                @endforeach
              </select>
              @if($errors->first('id_consulta'))
               <p class='text-danger'>{{$errors->first('id_consulta')}}</p>
              @endif
            </div>
          </div>
           <!--usado -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Usado:</label>
            <div class="col-md-5 col-sm-5">
              <input type="checkbox" name="usado" id="usado" value="1" @if($consulta->usado) checked @endif>
            </div>
          </div>
          <!--Botones -->
           <div class="field item form-group">
              <label class="col-form-label col-md-5 col-sm-5 label-align"></label>
              <div class="col-md-5 col-sm-5 ">
                  <button type="submit" value="Guardar" class="btn btn-success ">Enviar</button>
                  <a href="{{route('reporte_cupones')}}"><button type="button" class="btn btn-danger">Cancelar</button></a>
              </div>
            </div>

      </div>
    </div>
</div>
</form>
@endsection
