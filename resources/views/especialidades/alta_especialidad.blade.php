@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Alta Especialidad</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action="{{ route ('guardar_especialidad')}}" method="POST">
            {{csrf_field()}}
            <div class="row">
              <!--clave (solo se muestra) -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave especialidad</label>
                  <input type="text" class="form-control" value="{{$idsigue}}" name="id" disabled>
                </div>
              </div>

              <!--especialidad -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Especialidad *</label>
                  <input type="text" class="form-control" value="{{old('especialidad')}}" name="especialidad">
                  @if($errors->first('especialidad'))
                    <p class="text-danger">{{$errors->first('especialidad')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <button type="submit" class="btn btn-primary pull-right">Guardar</button>
            <a href="{{route('reporte_especialidades')}}">
              <button type="button" class="btn btn-primary pull-right">Salir</button>
            </a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@stop
