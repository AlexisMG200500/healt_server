@extends('plantilla')

@section('contenido')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 ml-auto mr-auto">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title">Ver Consulta</h4>
                    <p class="card-category">Datos de la consulta.</p>
                </div>
                <div class="card-body">

                    {{csrf_field()}}
                    <?php $sessiontipou = session('sessiontipo'); ?>

                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label class="bmd-label-floating">Clave consulta</label>
                                <input type="text" name="id" class="form-control" id="id" value="{{$consulta[0]->id}}"
                                    readonly="readonly">

                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label class="bmd-label-floating">Paciente</label>
                                <input type="text" name="paciente" class="form-control" id="paciente"
                                    value="{{$consulta[0]->paciente_nombre}} {{$consulta[0]->paciente_apellido_paterno}} {{$consulta[0]->paciente_apellido_materno}}" readonly="readonly">

                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="bmd-label-floating">Área de especialización</label>
                                <select class="form-control" name="id_especialidad" readonly="readonly">
                                    <option selected="selected" class="txtselect" value="{{$consulta[0]->id_especialidad}}">
                                        {{$consulta[0]->especialidad}}</option>
                                    {{--@foreach($especialidades as $esp)
                          
                        @endforeach--}}
                                </select>
                                @if($errors->first('idesp'))
                                <p class='text-danger'>{{$errors->first('idesp')}}</p>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="bmd-label-floating">Médico</label>
                                <select class="form-control" name="idmedico" readonly="readonly">
                                    <option selected="selected" value="{{$consulta[0]->id_medico}}" class="txtselect">
                                        {{$consulta[0]->nombre}} {{$consulta[0]->apellido_paterno}} {{$consulta[0]->apellido_materno}}
                                    </option>
                                    {{--@foreach($Medico as $medico)
                      
                      @endforeach--}}
                                </select>
                                @if($errors->first('idmedico'))
                                <p class='text-danger'>{{$errors->first('idmedico')}}</p>
                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label class="">Fecha de consulta</label>
                                <input type="text" name="fecha" class="form-control" id="fecha"
                                    value="{{$consulta[0]->fecha}}" readonly="readonly">
                                @if($errors->first('fecha'))
                                <p class="text-danger">{{$errors->first('fecha')}}</p>
                                @endif
                            </div>
                        </div>

            

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="bmd-label-floating">Peso (kg)</label>
                                <input type="text" class="form-control" name="peso" id="peso"
                                    value="{{$consulta[0]->peso}}" readonly="readonly">
                                @if($errors->first('peso'))
                                <p class="text-danger">{{$errors->first('peso')}}</p>
                                @endif
                            </div>
                        </div>

                    </div>

                    <!-- Signos vitales -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="bmd-label-floating">Talla (m)</label>
                                <input type="text" class="form-control" value="{{$consulta[0]->talla}}" readonly="readonly">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="bmd-label-floating">Temperatura (°C)</label>
                                <input type="text" class="form-control" value="{{$consulta[0]->temperatura}}" readonly="readonly">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="bmd-label-floating">Presión</label>
                                <input type="text" class="form-control" value="{{$consulta[0]->presion}}" readonly="readonly">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Motivo (síntomas del paciente)</label>
                                <textarea class="form-control" rows="3" readonly="readonly">{{$consulta[0]->motivo}}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Diagnóstico</label>
                                <textarea class="form-control" rows="3" readonly="readonly">{{$consulta[0]->diagnostico}}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Observaciones</label>
                                <div class="form-group">
                                    <label class="bmd-label-floating"> Observaciones del médico</label>
                                    <textarea class="form-control" rows="3" id="observaciones" name="observaciones"
                                        readonly="readonly">{{$consulta[0]->observaciones}}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="bmd-label-floating">Estatus</label>
                            <select class="form-control" name="id_status">
                                <option selected="selected" class="txtselect" value="{{$consulta[0]->id_status}}"
                                    readonly="readonly">{{$consulta[0]->status}}</option>
                                @foreach($status as $status)
                            <option value="{{$status->id}}">{{$status->status}}</option>
                                @endforeach
                            </select>
                            @if($errors->first('id_status'))
                            <p class="text-danger">{{$errors->first('id_status')}}</p>
                            @endif
                        </div>
                    </div>
                    <a href="{{route('reporte_consultas')}}">
                        <button type="button" class="btn btn-primary pull-right">Regresar a reporte</button>
                    </a>
                    <div class="clearfix"></div>

                    @include('archivos.lista')

                </div>
            </div>
        </div>

    </div>
</div>
@stop
