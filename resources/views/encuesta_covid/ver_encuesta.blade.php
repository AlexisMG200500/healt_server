@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">

                <div class="x_panel">
                    <h1>DETALLE ENCUESTA COVID</h1>
                     <br>
                  <div align="left">
                    <a href="{{route('reporte_encuestas')}}"><button type="button" class="btn btn-success" >Regresar al reporte</button></a>
                 </div>

                  <!-- Datos de la encuesta -->
                  <p><strong>Clave:</strong> {{$consulta->id}}</p>
                  <p><strong>Paciente:</strong> {{$consulta->nombre}} {{$consulta->apellido_paterno}} {{$consulta->apellido_materno}}</p>
                  <p><strong>Fecha:</strong> {{$consulta->fecha}}</p>
                  <p><strong>Resultado:</strong>
                    @if($consulta->resultado == 'apto')
                    <span class="badge badge-success">APTO</span>
                    @else
                    <span class="badge badge-danger">NO APTO</span>
                    @endif
                  </p>

                    <table class="table table-dark">
                      <thead>
                        <tr>
                             <th scope="col">Orden</th>
                             <th scope="col">Pregunta</th>
                             <th scope="col">Respuesta</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach($respuestas as $r)
             <tr>
               <th scope="row">{{$r->orden}}</th>
                <td>{{$r->pregunta}}</td>
                <td>
                  @if($r->respuesta)
                  <span class="badge badge-danger">Sí</span>
                  @else
                  <span class="badge badge-success">No</span>
                  @endif
                </td>
             </tr>
           @endforeach
                        </tbody>
                    </table>

              </div>
        </div>
@endsection
