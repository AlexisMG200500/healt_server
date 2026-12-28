@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Modificar Municipio</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action="{{ route ('guardar_cambios_municipio')}}" method="POST">
            {{csrf_field()}}
            <div class="row">
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave municipio</label>
                  <input type="text" class="form-control" value="{{$consulta->id}}" name="id" readonly="readonly">
                  @if($errors->first('id'))
                        <p class="text-danger"> {{$errors->first('id')}} </p>
                        @endif
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Municipio</label>
                  <input type="text" class="form-control" value="{{old('municipio', $consulta->municipio)}}" name="municipio">
                  @if($errors->first('municipio'))
                        <p class="text-danger"> {{$errors->first('municipio')}} </p>
                        @endif
                </div>
              </div>
            </div>

            <button type="submit" class="btn btn-primary pull-right">Guardar cambios</button>
            <a href="{{route('reporte_municipios')}}">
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
