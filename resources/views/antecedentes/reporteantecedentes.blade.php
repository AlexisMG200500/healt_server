@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">
                <div class="x_panel">
                    <h1>HISTORIAL CLINICO</h1>
                    <h4>Paciente: {{$paciente->nombre}} {{$paciente->apellido_paterno}} {{$paciente->apellido_materno}}</h4>
                     <br>
                  <div align="left">
                    <a href="{{route('altaantecedente',['id_paciente'=>$paciente->id])}}"><button type="button" class="btn btn-success" >Nuevo antecedente</button></a>
                    <a href="{{route('consulta_usuarios')}}"><button type="button" class="btn btn-secondary" >Regresar a pacientes</button></a>
                  </div>

                  @include('partials.mensajes')

                    <table class="table table-dark">
                      <thead>
                        <tr>
                             <th scope="col">Clave</th>
                             <th scope="col">Tipo</th>
                             <th scope="col">Descripcion</th>
                             <th scope="col">Fecha de registro</th>
                             <th scope="col">Operaciones</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach($consulta as $c)
             <tr>
               <th scope="row">{{$c->id}}</th>
                <td>{{$c->tipo}}</td>
                <td>{{$c->descripcion}}</td>
                <td>{{$c->created_at}}</td>
               <td>
                <a href="{{route('modificaantecedente',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-info">Modificar</button>
                </a>
                 @if($c->deleted_at)
                <a href="{{route('activaantecedente',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-warning">Activar</button>
                </a>
                <a href="{{route('borrarantecedente',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Borrar</button>
                </a>
                @else
                <a href="{{route('desactivaantecedente',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Desactivar</button>
                </a>
                @endif
               </td>
             </tr>
           @endforeach
                        </tbody>
                    </table>
                </div>
        </div>
@endsection
