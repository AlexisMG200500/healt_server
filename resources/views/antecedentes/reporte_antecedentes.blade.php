@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">
                <div class="x_panel">
                    <h1>HISTORIAL CLINICO</h1>
                    <h4>Paciente: {{$paciente->nombre}} {{$paciente->apellido_paterno}} {{$paciente->apellido_materno}}</h4>
                     <br>
                  <div align="left">
                    {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                    <a href="{{route('alta_antecedente',['id_paciente'=>$paciente->id])}}"><button type="button" class="btn btn-success" >Nuevo antecedente</button></a>
                    @endif
                    {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                    <a href="{{route('consulta_usuarios')}}"><button type="button" class="btn btn-secondary" >Regresar a pacientes</button></a>
                    @endif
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
                {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                <a href="{{route('modificar_antecedente',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-info">Modificar</button>
                </a>
                @endif
                 @if($c->deleted_at)
                {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                <a href="{{route('activar_antecedente',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-warning">Activar</button>
                </a>
                <a href="{{route('borrar_antecedente',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Borrar</button>
                </a>
                @endif
                @else
                {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                <a href="{{route('desactivar_antecedente',['id'=>$c->id])}}">
                  <button type="button" class="btn btn-danger">Desactivar</button>
                </a>
                @endif
                @endif
               </td>
             </tr>
           @endforeach
                        </tbody>
                    </table>
                </div>
        </div>
@endsection
