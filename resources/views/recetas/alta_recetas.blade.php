@extends('plantilla')

@section('contenido')
<?php

        $sessionnombre = session('sessionnombre');
        ?>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-11 ml-auto mr-auto">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title">Recetas</h4>
                    <p class="card-category">Completa este formulario </p>
                </div>


             <form action="{{ route ('guardar_receta')}}" method="POST">
             {{csrf_field()}}
                <div class="card-body">
                    <div class="row">
                    <div class="col-md-5">
                            <div class="form-group">
                                <label class="bmd-label-floating">Numero de receta:</label>
                                <input type="text" class="form-control" value="{{$idreceta}}" name="idreceta" id="idreceta" readonly>
                            </div>
                        </div>
                        <div class="col-md-5">
                                <div class="form-group">
                                    <label class="bmd-label-">Fecha:</label>
                                    <input type="date" id="txtfecha" name="txtfecha" class="form-control" value="{{ old('txtfecha', date('Y-m-d')) }}" />
                                    @if($errors->first('txtfecha'))
                                        <p class="text-danger"> {{$errors->first('txtfecha')}} </p>
                                    @endif
                                </div>
                        </div>
                    </div>
                    <div class="row">
                        <!-- La receta sale de una consulta: de ahi se sacan el paciente y el medico -->
                        <div class="col-md-10">
                            <div class="form-group">
                                <label class="bmd-label-floating">Consulta (paciente - médico)</label>
                                <select class="custom-select" name="consulta" id="consulta" onchange="ponerPrecioConsulta()">
                                    <option value="" data-precio="0">Seleccione una consulta</option>
                                    @foreach($consultas as $con)
                                        <option value="{{$con->id}}" data-precio="{{$con->precio_consulta}}" @if(old('consulta')==$con->id) selected @endif>
                                            #{{$con->id}} | {{$con->fecha}} | Paciente: {{$con->paciente}} {{$con->paciente_paterno}} | Médico: {{$con->medico}} {{$con->medico_paterno}} | {{$con->status}}
                                        </option>
                                    @endforeach
                                </select>
                                @if($errors->first('consulta'))
                                    <p class="text-danger"> {{$errors->first('consulta')}} </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Medicamentos: 5 filas fijas, las filas vacias no se guardan -->
                    <h4>Medicamentos</h4>
                    @if($errors->first('medicamento.0'))
                        <p class="text-danger"> {{$errors->first('medicamento.0')}} </p>
                    @endif
                    @for($i = 0; $i < 5; $i++)
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="bmd-label-floating">Medicamento {{$i + 1}}</label>
                                <select class="custom-select" name="medicamento[]" id="medicamento{{$i}}" onchange="calcular()">
                                    <option value="" data-precio="0">Selecciona un medicamento</option>
                                    @foreach($medicamentos as $med)
                                        <option value="{{$med->id}}" data-precio="{{$med->precio}}" @if(old('medicamento.'.$i)==$med->id) selected @endif>
                                            {{$med->nombre}} ({{$med->presentacion}}) - ${{$med->precio}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="bmd-label-floating">Cantidad</label>
                                <input type="number" min="1" class="form-control" name="cantidad[]" id="cantidad{{$i}}" value="{{ old('cantidad.'.$i, 1) }}" oninput="calcular()">
                                @if($errors->first('cantidad.'.$i))
                                    <p class="text-danger"> {{$errors->first('cantidad.'.$i)}} </p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="bmd-label-floating">Dosis</label>
                                <input type="text" class="form-control" name="dosis[]" id="dosis{{$i}}" value="{{ old('dosis.'.$i) }}" placeholder="Ej. 1 tableta cada 8 horas">
                                @if($errors->first('dosis.'.$i))
                                    <p class="text-danger"> {{$errors->first('dosis.'.$i)}} </p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="bmd-label-floating">Periodo</label>
                                <input type="text" class="form-control" name="periodo[]" id="periodo{{$i}}" value="{{ old('periodo.'.$i) }}" placeholder="Ej. 5 días">
                                @if($errors->first('periodo.'.$i))
                                    <p class="text-danger"> {{$errors->first('periodo.'.$i)}} </p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endfor

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                            <label>Indicaciones</label>
                            <div class="form-group">
                                <textarea class="form-control" rows="3" name="indicaciones">{{ old('indicaciones') }}</textarea>
                            </div>
                            </div>
                            @if($errors->first('indicaciones'))
                                    <p class="text-danger"> {{$errors->first('indicaciones')}} </p>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="bmd-label-">Precio consulta</label>
                                    <input type="text" class="form-control" name="costo_consulta" id="costo_consulta" value="{{ old('costo_consulta') }}" oninput="calcular()">
                                        @if($errors->first('costo_consulta'))
                                          <p class="text-danger"> {{$errors->first('costo_consulta')}} </p>
                                        @endif
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="bmd-label-">Costo adicional</label>
                                    <input type="text" class="form-control" name="costo_adicional" id="costo_adicional" value="{{ old('costo_adicional', 0) }}" oninput="calcular()">
                                        @if($errors->first('costo_adicional'))
                                          <p class="text-danger"> {{$errors->first('costo_adicional')}} </p>
                                        @endif
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="bmd-label-">Precio de los medicamentos</label>
                                    <!-- Solo se muestra, el servidor vuelve a calcularlo -->
                                    <input type="text" class="form-control" id="precio_medicamentos" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="bmd-label-">Total a pagar</label>
                                    <input type="text" class="form-control" id="total" readonly>
                                </div>
                            </div>
                        </div>
            <button type="submit" class="btn btn-primary pull-right" name="boton" id="boton">Guardar Receta </button>
            <div class="clearfix"></div>
                </div>
        </form>
            </div>
        </div>
    </div>
</div>

    <script type="text/javascript">
  function startTime(){ today=new Date(); h=today.getHours(); m=today.getMinutes();
        s=today.getSeconds(); m=checkTime(m); s=checkTime(s);
        var reloj = document.getElementById('reloj');
        if (reloj) { reloj.innerHTML=h+":"+m+":"+s; }
        t=setTimeout('startTime()',500);}
     function checkTime(i) {if (i<10) {i="0" + i;}return i;}
      window.onload=function(){startTime(); calcular();}

  // Al elegir la consulta ponemos el precio de consulta del medico
  function ponerPrecioConsulta(){
        var select = document.getElementById("consulta");
        var precio = select.options[select.selectedIndex].getAttribute("data-precio");
        document.getElementById("costo_consulta").value = precio;
        calcular();
  }

  // Suma: consulta + adicional + (cantidad * precio) de cada medicamento
  function calcular(){
        try {
            var consulta = parseFloat(document.getElementById("costo_consulta").value) || 0;
            var adicional = parseFloat(document.getElementById("costo_adicional").value) || 0;
            var medicamentos = 0;
            for (var i = 0; i < 5; i++) {
                var select = document.getElementById("medicamento" + i);
                var precio = parseFloat(select.options[select.selectedIndex].getAttribute("data-precio")) || 0;
                var cantidad = parseInt(document.getElementById("cantidad" + i).value) || 0;
                if (select.value != "") {
                    medicamentos = medicamentos + (precio * cantidad);
                }
            }
            document.getElementById("precio_medicamentos").value = medicamentos.toFixed(2);
            document.getElementById("total").value = (consulta + adicional + medicamentos).toFixed(2);
        } catch(e){}
    }
  $("#boton").on({
      'mouseover': function () {
          $(this).text("Registrar receta en la tabla");
      },
      'mouseout': function () {
          $(this).text("Guardar receta")
      }
  })

</script>

@stop
