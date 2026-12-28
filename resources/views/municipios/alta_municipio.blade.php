@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Alta Municipio</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action="{{ route ('guardar_municipio')}}" method="POST">
            {{csrf_field()}}
            <div class="row">
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave municipio</label>
                  <input type="text" class="form-control" value="{{$idsigue}}" name="id" disabled>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Municipio</label>
                  <input type="text" class="form-control" value="{{old('municipio')}}" name="municipio">
                  @if($errors->first('municipio'))
                        <p class="text-danger"> {{$errors->first('municipio')}} </p>
                        @endif
                </div>
              </div>
            </div>

            <button type="submit" class="btn btn-primary pull-right">Guardar municipio</button>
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
