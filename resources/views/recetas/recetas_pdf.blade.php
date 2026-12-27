<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>PDF | Recetas</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- css estilos -->
    @include('partials.pdf_estilos')

</head>

<body>
    <div class="container">
        <img src="../public/img/clinicalogo1.png" />
        <h2 class="mb-4"> REGISTRO DE RECETAS</h2> <hr>
        <table class="table table-striped table-hover" border="1">
            <thead>
                <tr>
                    <th scope="col">N°</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Paciente</th>
                    <th scope="col">Medico</th>
                    <th scope="col">Consulta</th>
                    <th scope="col">Costo consulta</th>
                    <th scope="col">Costo adicional</th>
                    <th scope="col">Total Pagar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pdfrecetas as $pdfr)
                <tr>
                <td>{{ $pdfr->id}}</td>
                <td>{{ $pdfr->fecha}}</td>
                <td>{{ $pdfr->paciente}} {{ $pdfr->paciente_paterno}}</td>
                <td>{{ $pdfr->medico}} {{ $pdfr->medico_paterno}}</td>
                <td>{{ $pdfr->id_consulta}}</td>
                <td>{{ $pdfr->costo_consulta}}</td>
                <td>{{ $pdfr->costo_adicional}}</td>
                <td>{{ $pdfr->total}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
