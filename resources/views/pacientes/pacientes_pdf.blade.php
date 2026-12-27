<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>PDF | PACIENTES</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- css estilos -->
    @include('partials.pdf_estilos')

</head>

<body>
    <div class="container">
        <img src="../public/img/clinicalogo1.png" />
        <h2 class="mb-4"> REGISTRO DE PACIENTES</h2> <hr>
        <table class="table table-striped table-hover" border="1">
            <thead>
                <tr>
                    <th scope="col">N°</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Sexo</th>
                    <th scope="col">Tipo de sangre</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Correo electronico</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pacientes as $paciente)
                <tr>
                <td>{{ $paciente->id}}</td>
                <td>{{ $paciente->nombre}} {{$paciente->apellido_paterno}} {{$paciente->apellido_materno}}</td>
                <td>{{ $paciente->sexo}}</td>
                <td>{{ $paciente->tipo_sangre}}</td>
                <td>{{ $paciente->telefono}}</td>
                <td>{{ $paciente->email}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
