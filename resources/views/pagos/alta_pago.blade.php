@extends('plantilla')
@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Pagar receta</h4>
          <p class="card-category">Completa este formulario</p>
        </div>
        <div class="card-body">

          <!-- Errores del cupón -->
          @include('partials.mensajes')

          <form action = "{{route('guardar_pago')}}" method = "POST">
            {{csrf_field()}}
            <div class="row">
              <!-- Receta -->
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Receta</label>
                  <input type="text" name="id_receta" id="id_receta" value="{{$receta->id}}" readonly='readonly' class="form-control">
                  @if($errors->first('id_receta'))
                    <p class='text-danger'>{{$errors->first('id_receta')}}</p>
                  @endif
                </div>
              </div>
              <!-- Paciente -->
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Paciente</label>
                  <input type="text" value="{{$receta->paciente}} {{$receta->paciente_paterno}} {{$receta->paciente_materno}}" readonly='readonly' class="form-control">
                </div>
              </div>
              <!-- Total de la receta -->
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label class="bmd-label-floating">Total de la receta</label>
                  <input type="text" value="${{$receta->total}}" readonly='readonly' class="form-control">
                </div>
              </div>
            </div>

            <div class="row">
              <!-- Método de pago -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Método de pago *</label>
                  <select name="metodo" id="metodo" class="form-control">
                    <option value="">Selecciona un método</option>
                    <option value="efectivo" @if(old('metodo') == 'efectivo') selected @endif>Efectivo</option>
                    <option value="tarjeta" @if(old('metodo') == 'tarjeta') selected @endif>Tarjeta</option>
                    <option value="transferencia" @if(old('metodo') == 'transferencia') selected @endif>Transferencia</option>
                  </select>
                  @if($errors->first('metodo'))
                    <p class='text-danger'>{{$errors->first('metodo')}}</p>
                  @endif
                </div>
              </div>
              <!-- Cupón (opcional) -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label class="bmd-label-floating">Código de cupón (opcional, por ejemplo SALUD001)</label>
                  <input type="text" name="codigo" id="codigo" value="{{old('codigo')}}" class="form-control">
                  @if($errors->first('codigo'))
                    <p class='text-danger'>{{$errors->first('codigo')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <!--Botones -->
            <button type="submit" value="Guardar" class="btn btn-primary pull-right">Pagar</button>
            <a href="{{route('reporte_recetas')}}" class="btn btn-danger pull-right">Cancelar</a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
