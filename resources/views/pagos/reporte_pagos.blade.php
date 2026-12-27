@extends('plantilla')
@section('contenido')
<div class="right_col" role="main">
    <div class="x_panel">
        <h1>REPORTE PAGOS</h1>
        <br>
        <div align="left">
            <!-- Para pagar se elige la receta desde el reporte de recetas -->
            <a href="{{route('reporte_recetas')}}"><button type="button" class="btn btn-success">Pagar una receta</button></a>
        </div>

        <!--Sesiones Flash -->
        @include('partials.mensajes')

        <table class="table table-dark">
            <thead>
                <tr>
                    <th scope="col">Clave</th>
                    <th scope="col">Receta</th>
                    <th scope="col">Paciente</th>
                    <th scope="col">Monto</th>
                    <th scope="col">Cupón</th>
                    <th scope="col">Descuento</th>
                    <th scope="col">Total</th>
                    <th scope="col">Método</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Operaciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consulta as $c)
                <tr>
                    <th scope="row">{{$c->id}}</th>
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
                            <button type="button" class="btn btn-success">Comprobante</button>
                        </a>
                        <a href="{{route('borrar_pago',['id'=>$c->id])}}">
                            <button type="button" class="btn btn-danger">Borrar</button>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
