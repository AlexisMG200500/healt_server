@extends('plantilla')
@section('contenido')
<div class="right_col" role="main">
    <div class="control">
      <h1>PAGAR RECETA</h1>

      <!-- Errores del cupón -->
      @include('partials.mensajes')

<form action = "{{route('guardar_pago')}}" method = "POST">
        {{csrf_field()}}
      <div class="x_content">
          <!-- Receta -->
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Receta:</label>
           <div class="col-md-5 col-sm-5">
             <input type="text" name="id_receta" id="id_receta" value="{{$receta->id}}" readonly='readonly' class="form-control">
             @if($errors->first('id_receta'))
              <p class='text-danger'>{{$errors->first('id_receta')}}</p>
             @endif
           </div>
          </div>
          <!-- Paciente -->
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Paciente:</label>
           <div class="col-md-5 col-sm-5">
             <input type="text" value="{{$receta->paciente}} {{$receta->paciente_paterno}} {{$receta->paciente_materno}}" readonly='readonly' class="form-control">
           </div>
          </div>
          <!-- Total de la receta -->
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Total de la receta:</label>
           <div class="col-md-5 col-sm-5">
             <input type="text" value="${{$receta->total}}" readonly='readonly' class="form-control">
           </div>
          </div>
          <!-- Método de pago -->
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Método de pago:<span
                class="required">*</span></label>
            <div class="col-md-5 col-sm-5">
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
          <div class="field item form-group">
            <label class="col-form-label col-md-5 col-sm-5  label-align">Código de cupón:</label>
            <div class="col-md-5 col-sm-5">
              <input type="text" name="codigo" id="codigo" value="{{old('codigo')}}" class="form-control" placeholder="Opcional, por ejemplo SALUD001">
              @if($errors->first('codigo'))
               <p class='text-danger'>{{$errors->first('codigo')}}</p>
              @endif
            </div>
          </div>
          <!--Botones -->
           <div class="field item form-group">
              <label class="col-form-label col-md-5 col-sm-5 label-align"></label>
              <div class="col-md-5 col-sm-5 ">
                  <button type="submit" value="Guardar" class="btn btn-success ">Pagar</button>
                  <a href="{{route('reporte_recetas')}}" class="btn btn-danger">Cancelar</a>
              </div>
            </div>
      </div>
</form>
    </div>
</div>
@endsection
