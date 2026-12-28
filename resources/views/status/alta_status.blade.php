@extends('plantilla')

@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Alta Estatus de consulta</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action="{{ route ('guardar_status')}}" method="POST">
            {{csrf_field()}}
            <div class="row">
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave estatus</label>
                  <input type="text" class="form-control" value="{{$idsigue}}" name="id" disabled>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Estatus</label>
                  <input type="text" class="form-control" value="{{old('status')}}" name="status">
                  @if($errors->first('status'))
                        <p class="text-danger"> {{$errors->first('status')}} </p>
                        @endif
                </div>
              </div>
            </div>

            {{-- Aviso: el nombre del estatus se ve en todas las consultas --}}
            <p class="text-warning">Nota: el nombre del estatus es lo que muestran todas las consultas que lo tengan.</p>

            <button type="submit" class="btn btn-primary pull-right">Guardar</button>
            <a href="{{route('reporte_status')}}">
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
