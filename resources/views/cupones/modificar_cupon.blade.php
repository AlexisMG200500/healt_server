@extends('plantilla')
@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Modificar Cupón</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">
          <form action = "{{route('guardar_cambios_cupon')}}" method = "POST">
            {{csrf_field()}}
            <div class="row">
              <!--clave -->
              <div class="col-12 col-md-6 col-lg-2">
                <div class="form-group">
                  <label class="bmd-label-floating">Clave cupón</label>
                  <input type="text" name="id" id="id" value="{{$consulta->id}}"  readonly='readonly' class="form-control" tabindex="5">
                  @if($errors->first('id'))
                   <p class='text-danger'>{{$errors->first('id')}}</p>
                  @endif
                </div>
              </div>
              <!--codigo -->
              <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Código * (Ejemplo: SALUD011)</label>
                  <input type="text" name="codigo" id="codigo" value="{{old('codigo', $consulta->codigo)}}" class="form-control" tabindex="5">
                  @if($errors->first('codigo'))
                   <p class='text-danger'>{{$errors->first('codigo')}}</p>
                  @endif
                </div>
              </div>
              <!--porcentaje -->
              <div class="col-12 col-md-6 col-lg-3">
                <div class="form-group">
                  <label class="bmd-label-floating">Porcentaje de descuento * (1 a 100)</label>
                  <input type="number" step="0.01" name="porcentaje" id="porcentaje" value="{{old('porcentaje', $consulta->porcentaje)}}" class="form-control" tabindex="5">
                  @if($errors->first('porcentaje'))
                   <p class='text-danger'>{{$errors->first('porcentaje')}}</p>
                  @endif
                </div>
              </div>
              <!--fecha vencimiento -->
              <div class="col-12 col-md-6 col-lg-3">
                <div class="form-group">
                  <label class="bmd-label-static">Fecha de vencimiento *</label>
                  <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" value="{{old('fecha_vencimiento', $consulta->fecha_vencimiento)}}" class="form-control" tabindex="5">
                  @if($errors->first('fecha_vencimiento'))
                   <p class='text-danger'>{{$errors->first('fecha_vencimiento')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <div class="row">
              <!--descripcion -->
              <div class="col-12">
                <div class="form-group">
                  <label class="bmd-label-floating">Descripción</label>
                  <input type="text" name="descripcion" id="descripcion" value="{{old('descripcion', $consulta->descripcion)}}" class="form-control" tabindex="5">
                  @if($errors->first('descripcion'))
                   <p class='text-danger'>{{$errors->first('descripcion')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <div class="row">
              <!--paciente -->
              <div class="col-12 col-md-6 col-lg-5">
                <div class="form-group">
                  <label class="bmd-label">Paciente</label>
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
              <!-- Si el cupón ya fue usado se sabe por el pago -->
            </div>

            <!--Botones -->
            <button type="submit" value="Guardar" class="btn btn-primary pull-right">Guardar cambios</button>
            <a href="{{route('reporte_cupones')}}" class="btn btn-primary pull-right">Salir</a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
