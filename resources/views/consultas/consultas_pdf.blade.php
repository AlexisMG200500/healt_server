<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>PDF | CONSULTAS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- css estilos -->
    @include('partials.pdf_estilos')

</head>

<body>
    <div class="container">
        <img src="../public/img/clinicalogo1.png" />
        <h2 class="mb-4"> REGISTRO DE CONSULTAS </h2> <hr>
        <table class="table table-striped table-hover" border="1">
            <thead>
                <tr>
                    <th scope="col">N°</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Hora</th>
                    <th scope="col">Paciente</th>
                    <th scope="col">Área</th>
                    <th scope="col">Medico</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pdfconsulta as $con)
                <tr>
                <td>{{ $con->id}}</td>
                <td>{{ \Carbon\Carbon::parse($con->fecha)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($con->fecha)->format('H:i') }}</td>
                <td>{{ $con->paciente_nombre}} {{ $con->paciente_apellido_paterno}} {{ $con->paciente_apellido_materno}}</td>
                <td>{{ $con->especialidad }}</td>
                <td>{{ $con->nombre}} {{ $con->apellido_paterno}} {{ $con->apellido_materno}}</td>
                <td>{{ $con->status}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
