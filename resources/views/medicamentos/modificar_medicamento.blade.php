@extends('plantilla')
@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Modificar Medicamento</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action = "{{route('guardar_cambios_medicamento')}}" method = "POST">
            {{csrf_field()}}
            <div class="row">
              <!--clave -->
              <div class="col-12 col-md-6 col-lg-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave medicamento</label>
                  <input type="text" name="id" id="id" value="{{$consulta->id}}"  readonly='readonly' class="form-control" tabindex="5">
                  @if($errors->first('id'))
                   <p class='text-danger'>{{$errors->first('id')}}</p>
                  @endif
                </div>
              </div>
              <!--nombre -->
              <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Nombre * (Ej. Paracetamol 500 mg)</label>
                  <input type="text" name="nombre" id="nombre" value="{{old('nombre', $consulta->nombre)}}" class="form-control" tabindex="5">
                  @if($errors->first('nombre'))
                   <p class='text-danger'>{{$errors->first('nombre')}}</p>
                  @endif
                </div>
              </div>
              <!--presentacion -->
              <div class="col-12 col-md-6 col-lg-3">
                <div class="form-group">
                  <label class="bmd-label">Presentación *</label>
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
              <div class="col-12 col-md-6 col-lg-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Precio * (Ej. 35.50)</label>
                  <input type="text" name="precio" id="precio" value="{{old('precio', $consulta->precio)}}" class="form-control" tabindex="5">
                  @if($errors->first('precio'))
                   <p class='text-danger'>{{$errors->first('precio')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <!--Botones -->
            <button type="submit" value="Guardar" class="btn btn-primary pull-right">Guardar cambios</button>
            <a href="{{route('reporte_medicamentos')}}" class="btn btn-primary pull-right">Salir</a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
