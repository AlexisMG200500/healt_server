@extends('plantilla')
@section('contenido')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-md-11 ml-auto mr-auto">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Modificar Antecedente</h4>
          <p class="card-category">Paciente: {{$paciente->nombre}} {{$paciente->apellido_paterno}} {{$paciente->apellido_materno}}</p>
        </div>
        <div class="card-body">
          <form action = "{{route('guardar_cambios_antecedente')}}" method = "POST">
            {{csrf_field()}}
            <input type="hidden" name="id" value="{{$consulta->id}}">
            <div class="row">
              <!--tipo -->
              <div class="col-12 col-md-6 col-lg-4">
                <div class="form-group">
                  <label class="bmd-label">Tipo *</label>
                  <select name="tipo" id="tipo" class="form-control">
                    <option value="">Selecciona el tipo</option>
                    @foreach(['alergia','enfermedad crónica','cirugía','medicamento actual','otro'] as $t)
                    <option value="{{$t}}" @if(old('tipo', $consulta->tipo) == $t) selected @endif>{{$t}}</option>
                    @endforeach
                  </select>
                  @if($errors->first('tipo'))
                   <p class='text-danger'>{{$errors->first('tipo')}}</p>
                  @endif
                </div>
              </div>
              <!--descripcion -->
              <div class="col-12 col-md-6 col-lg-8">
                <div class="form-group">
                  <label class="bmd-label-floating">Descripcion *</label>
                  <textarea name="descripcion" id="descripcion" class="form-control" maxlength="255" rows="3">{{old('descripcion', $consulta->descripcion)}}</textarea>
                  @if($errors->first('descripcion'))
                   <p class='text-danger'>{{$errors->first('descripcion')}}</p>
                  @endif
                </div>
              </div>
            </div>

            <!--Botones -->
            <button type="submit" value="Guardar" class="btn btn-primary pull-right">Guardar cambios</button>
            <a href="{{route('antecedentes',['id_paciente'=>$paciente->id])}}" class="btn btn-primary pull-right">Salir</a>
            <div class="clearfix"></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
