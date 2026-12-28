@extends('plantilla')

@section('contenido')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-11 ml-auto mr-auto">
            <div class="card encuesta-covid">
                <div class="card-header card-header-primary">
                    <h4 class="card-title">Encuesta Covid</h4>
                    <p class="card-category">Completa este formulario para tu mayor seguridad durante esta cuarentena.</p>
                </div>

                <!-- Mensajes del resultado -->
                @include('partials.mensajes')
                @if ($errors->any())
                <div class="alert alert-danger">
                  Contesta todas las preguntas (Sí o No) y elige el paciente.
                </div>
                @endif

<form action = "{{route('guardar_encuesta')}}" method = "POST">
        {{csrf_field()}}
                <!-- Paciente: si inició sesión se usa su id, si no se elige de la lista -->
                @if (session('sessiontipo') == 'paciente')
                <input type="hidden" name="id_usuario" value="{{session('sessionidusuario')}}">
                @else
                <div class="field item form-group" style="margin-left: 110px; margin-top: 15px; width: 670px;">
                  <label class="col-form-label">Paciente:<span class="required" style="color:red;">*</span></label>
                  <select name="id_usuario" class="form-control">
                    <option value="">Selecciona un paciente</option>
                    @foreach($usuarios as $u)
                    <option value="{{$u->id}}" @if(old('id_usuario') == $u->id) selected @endif>{{$u->nombre}} {{$u->apellido_paterno}} {{$u->apellido_materno}}</option>
                    @endforeach
                  </select>
                  @if($errors->first('id_usuario'))
                   <p class='text-danger'>{{$errors->first('id_usuario')}}</p>
                  @endif
                </div>
                @endif

                <table  border="1" class="table table-striped" cellpadding="1" cellspacing="1" style="width:670px;"><thead><tr class="titulos"><th  class="card-title"  colspan="2" scope="col"><strong  class="card-title">Tener uno o más de los siguientes síntomas justifica el retiro inmediato del lugar de trabajo</strong></th>
		</tr></thead><tbody>
		<!-- Preguntas de la BD: las de orden 1 a 6 van en la primera tabla -->
		@foreach($preguntas as $pregunta)
		@if($pregunta->orden <= 6)
		<tr><td>{{$pregunta->pregunta}}</td>
			<td style="width: 250px;" class="radio"><input name="respuesta[{{$pregunta->id}}]" type="radio" value="si" @if(old('respuesta.'.$pregunta->id) == 'si') checked @endif /> Sí   <input name="respuesta[{{$pregunta->id}}]" type="radio" value="no" @if(old('respuesta.'.$pregunta->id) == 'no') checked @endif /> No</td>
		</tr>
		@endif
		@endforeach
		</tbody></table><table class="table table-striped" border="1" cellpadding="1" cellspacing="1" style="width:670px;"><thead><tr  class="titulos"><th class="card-title" colspan="2" scope="col"><strong>Tener Dos o más de los siguientes síntomas justifica el retiro inmediato del lugar de trabajo</strong></th>
		</tr></thead><tbody>
		<!-- Las de orden 7 en adelante van en la segunda tabla -->
		@foreach($preguntas as $pregunta)
		@if($pregunta->orden > 6)
		<tr><td>{{$pregunta->pregunta}}</td>
			<td style="width: 250px;" class="radio"><input name="respuesta[{{$pregunta->id}}]" type="radio" value="si" @if(old('respuesta.'.$pregunta->id) == 'si') checked @endif /> Sí   <input name="respuesta[{{$pregunta->id}}]" type="radio" value="no" @if(old('respuesta.'.$pregunta->id) == 'no') checked @endif /> No</td>
		</tr>
		@endif
		@endforeach
		</tbody></table><table class="table table-striped" border="1" cellpadding="1" cellspacing="1" style="width:670px;"><thead><tr><th scope="col">DETALLES</th>
		</tr></thead><tbody><tr><td>
			<p><strong>Fiebre:</strong></p>

			<ul><li>
				<p>Una fiebre intermitente, es decir, que va y vuelve, también cumple con este criterio.</p>
				</li>
				<li>
				<p><span style="font-size: inherit;">Una sola medición oral de la temperatura corporal de 38.1°C o más también cumple este criterio</span><a href="#note" style="font-size: inherit;"><sup>1</sup></a><span style="font-size: inherit;">.</span></p>
				</li>
			</ul></td>
		</tr><tr><td>
			<p><strong>Tos:</strong></p>

			<ul><li>Pocas personas, como los fumadores crónicos, pueden desarrollar tos con regularidad. La tos habitual no cumple este criterio, pero cualquier cambio en la tos, como el aumento de la frecuencia o la aparición de esputo, sí lo cumple.</li>
			</ul></td>
		</tr><tr><td>
			<p><strong>Dificultad para respirar:</strong></p>

			<ul><li>Algunas personas, como los asmáticos, pueden tener razones específicas de su condición que no están relacionadas con la COVID-19 y que explican sus dificultades respiratorias. Cualquier dificultad para respirar que no sea de otras causas obvias cumple con este criterio.</li>
			</ul></td>
		</tr><tr><td>
			<p><strong>Pérdida repentina del olfato:</strong></p>

			<ul><li>La pérdida repentina del sentido del olfato sin congestión nasal, con o sin pérdida del gusto, cumple con este criterio, ya sea sola o en combinación con otros síntomas.<a id="note" name="note"></a></li>
			</ul></td>
		</tr></tbody></table>

                <!--Botones -->
                <div class="botones-encuesta" style="margin-left: 110px; margin-bottom: 20px;">
                    <button type="submit" value="Guardar" class="btn btn-success ">Enviar</button>
                </div>
</form>

            </div>
        </div>
    </div>
</div>

<style>
    table {
    align:center;
    margin: 0 0 10px 0;
    padding: 0;
    width: 100%;
    color: black;
}
table, thead, tbody, tr, th, td {
    border-color: #ccc;
    border-radius:10px;
     box-shadow:  0 0 5px #71FB75;
}


tr,table{
    color: black;
    margin-left: 110px;
    margin-top: 25px;
    
    
}
th {
    text-align: center;
    background-color:#71FB75;
    box-shadow: 20px;
    
}
.radio{
    text-align: center;
    font-family: arial;
}



</style>
@stop
