<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>PDF | MEDICOS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- css estilos -->
    @include('partials.pdf_estilos')

</head>

<body>
    <div class="container">
        <img src="../public/img/clinicalogo1.png" />
        <h2 class="mb-4"> REGISTRO DE MEDICOS</h2> <hr>
        <table class="table table-striped table-hover" border="1">
            <thead>
                <tr>
                    <th scope="col">N°</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Correo electronico</th>
                    <th scope="col">Especialidad</th>
                    <th scope="col">Horario</th>
                    <th scope="col">Precio consulta</th>
                </tr>
            </thead>
            <tbody>
                @php $dias = [1=>'Lun', 2=>'Mar', 3=>'Mié', 4=>'Jue', 5=>'Vie', 6=>'Sáb', 7=>'Dom']; @endphp
                @foreach($medicos as $medico)
                <tr>
                <td>{{ $medico->id}}</td>
                <td>{{ $medico->nombre}} {{$medico->apellido_paterno}} {{$medico->apellido_materno}}</td>
                <td>{{ $medico->telefono}}</td>
                <td>{{ $medico->email}}</td>
                <td>{{ $medico->especialidad }}</td>
                <td>
                    {{-- Horarios por dia (tabla horarios_medico) --}}
                    @foreach(($horarios[$medico->id] ?? []) as $h)
                      {{ $dias[$h->dia_semana] ?? '' }} {{ substr($h->hora_inicio,0,5) }}-{{ substr($h->hora_fin,0,5) }}<br>
                    @endforeach
                </td>
                <td>${{ $medico->precio_consulta}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
