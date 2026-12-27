@extends('plantilla')
@section('contenido')
 <div class="right_col" role="main">
                <div class="x_panel">
                    <h1>HORARIOS DE MÉDICOS</h1>
                     <br>
                    <table class="table table-dark">
                      <thead>
                        <tr>
                             <th scope="col">Clave</th>
                             <th scope="col">Médico</th>
                             <th scope="col">Especialidad</th>
                             <th scope="col">Operaciones</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach($medicos as $m)
             <tr>
               <th scope="row">{{$m->id}}</th>
                <td>{{$m->nombre}} {{$m->apellido_paterno}} {{$m->apellido_materno}}</td>
                <td>{{$m->especialidad}}</td>
               <td>
                <a href="{{route('horarios',['id'=>$m->id])}}">
                  <button type="button" class="btn btn-info">Ver horarios</button>
                </a>
               </td>
             </tr>
           @endforeach
                        </tbody>
                    </table>
              </div>
        </div>
@endsection
