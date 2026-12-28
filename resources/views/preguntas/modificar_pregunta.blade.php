@extends('plantilla')
@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Modificar pregunta</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action = "{{route('guardar_cambios_pregunta')}}" method = "POST">
            {{csrf_field()}}
            <div class="row">
              <!--clave -->
              <div class="col-12 col-md-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave pregunta *</label>
                  <input type="text" name="id" id="id" value="{{$consulta->id}}" readonly='readonly' class="form-control">
                  @if($errors->first('id'))
                    <p class='text-danger'>{{$errors->first('id')}}</p>
                  @endif
                </div>
              </div>
              <!--pregunta -->
              <div class="col-12 col-md-8">
                <div class="form-group">
                  <label class="bmd-label-floating">Pregunta *</label>
                  <input type="text" name="pregunta" id="pregunta" value="{{old('pregunta', $consulta->pregunta)}}" class="form-control">
                  @if($errors->first('pregunta'))
                    <p class='text-danger'>{{$errors->first('pregunta')}}</p>
                  @endif
                </div>
              </div>
              <!--orden -->
              <div class="col-12 col-md-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Orden *</label>
                  <input type="number" name="orden" id="orden" value="{{old('orden', $consulta->orden)}}" class="form-control">
                  @if($errors->first('orden'))
                    <p class='text-danger'>{{$errors->first('orden')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <!--Botones -->
            <button type="submit" value="Guardar" class="btn btn-primary pull-right">Guardar cambios</button>
            <a href="{{route('reporte_preguntas')}}" class="btn btn-primary pull-right">Salir</a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
