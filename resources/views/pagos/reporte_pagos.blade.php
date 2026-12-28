@extends('plantilla')
@section('contenido')
@include('partials.estilos_tabla')

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Reporte Pagos</h4>
        </div>
        <div>
          <!-- Para pagar se elige la receta desde el reporte de recetas -->
          <a href="{{route('reporte_recetas')}}">
            <button type="button" class="btn btn-primary pull-right">Pagar una receta</button>
          </a>
        </div>

        <!--Sesiones Flash -->
        @include('partials.mensajes')

        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead class=" text-primary">
                <th> Clave </th>
                <th> Receta </th>
                <th> Paciente </th>
                <th> Monto </th>
                <th> Cupón </th>
                <th> Descuento </th>
                <th> Total </th>
                <th> Método </th>
                <th> Fecha </th>
                <th> Operaciones </th>
              </thead>
              <tbody>
                @foreach($consulta as $c)
                <tr>
                  <td>{{$c->id}}</td>
                  <td>{{$c->id_receta}}</td>
                  <td>{{$c->paciente}} {{$c->paciente_paterno}} {{$c->paciente_materno}}</td>
                  <td>${{$c->monto}}</td>
                  <td>
                    @if($c->cupon)
                      {{$c->cupon}} ({{$c->porcentaje}}%)
                    @else
                      Sin cupón
                    @endif
                  </td>
                  <td>${{$c->descuento}}</td>
                  <td>${{$c->total}}</td>
                  <td>{{ucfirst($c->metodo)}}</td>
                  <td>{{$c->fecha}}</td>
                  <td>
                    <a href="{{route('pago_pdf',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-success btn-sm">Comprobante</button>
                    </a>
                    <a href="{{route('borrar_pago',['id'=>$c->id])}}">
                      <button type="button" class="btn btn-danger btn-sm">Borrar</button>
                    </a>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
