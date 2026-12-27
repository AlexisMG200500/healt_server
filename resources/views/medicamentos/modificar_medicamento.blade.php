@extends('plantilla')
@section('contenido')
<div class="right_col" role="main">
    <div class="control">
      <h1>MODIFICAR MEDICAMENTO</h1>
<form action = "{{route('guardar_cambios_medicamento')}}" method = "POST">
        {{csrf_field()}}
      <div class="x_content">
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Clave medicamento:<span
             class="required">*</span>
            </label>
           <div class="col-md-5 col-sm-5">
             <input type="text" name="id" id="id" value="{{$consulta->id}}"  readonly='readonly' class="form-control" tabindex="5">
             @if($errors->first('id'))
              <p class='text-danger'>{{$errors->first('id')}}</p>
             @endif
           </div>
          </div>
           <!--nombre -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Nombre:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="text" name="nombre" id="nombre" value="{{old('nombre', $consulta->nombre)}}" class="form-control" placeholder="Ej. Paracetamol 500 mg" tabindex="5">
              @if($errors->first('nombre'))
               <p class='text-danger'>{{$errors->first('nombre')}}</p>
              @endif
            </div>
          </div>
           <!--presentacion -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Presentación:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <?php $presentacionelegida = old('presentacion', $consulta->presentacion); ?>
              <select name="presentacion" id="presentacion" class="form-control" tabindex="5">
                <option value="">Selecciona una presentación</option>
                @foreach(['Tableta','Cápsula','Jarabe','Suspensión','Crema','Pomada','Gotas','Inyección'] as $pre)
                  <option value="{{$pre}}" @if($presentacionelegida == $pre) selected @endif>{{$pre}}</option>
                @endforeach
              </select>
              @if($errors->first('presentacion'))
               <p class='text-danger'>{{$errors->first('presentacion')}}</p>
              @endif
            </div>
          </div>
           <!--precio -->
           <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Precio:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
              <input type="text" name="precio" id="precio" value="{{old('precio', $consulta->precio)}}" class="form-control" placeholder="Ej. 35.50" tabindex="5">
              @if($errors->first('precio'))
               <p class='text-danger'>{{$errors->first('precio')}}</p>
              @endif
            </div>
          </div>
          <!--Botones -->
           <div class="field item form-group">
              <label class="col-form-label col-md-5 col-sm-5 label-align"></label>
              <div class="col-md-5 col-sm-5 ">
                  <button type="submit" value="Guardar" class="btn btn-success ">Enviar</button>
                  <a href="{{route('reporte_medicamentos')}}"><button type="button" class="btn btn-danger">Cancelar</button></a>
              </div>
            </div>

      </div>
    </div>
</div>
</form>
@endsection
