<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>COMPROBANTE DE PAGO</title>
    <style>
    *{
        padding:0px;
        margin: 0px;
    }
.encabezado {
    height: auto;
    width: auto;
    margin-top:10px;
}
.imagen {
    float: left;
}
.informacionmedico {
    text-align: center;
    margin-left: auto;
    margin-right: 50px;
    padding: 20px;
}
.linea {
    margin-top: 1px;
    color: black;
    height: 3px;
}
.informacionpaciente {
    margin-top: 20px;
    margin-left: 20px;
    text-decoration-line: underline;
}
.fecha {
    float: right;
    margin-right: 20px;
    text-decoration-line: underline;
}
.tablapago{
    width: 90%;
    margin: 30px auto 0 auto;
    border-collapse: collapse;
    font-family: 'Courier New', Courier, monospace;
    font-size: 16px;
}
.tablapago th, .tablapago td{
    border-bottom: 1px solid #999999;
    padding: 6px;
    text-align: left;
}
p{
    font-family: 'Courier New', Courier, monospace;
    font-size: 18px;
}
    </style>
</head>

<body>
    @foreach($pago as $c)
    <div class="encabezado">
        <div class="imagen">
            <img src="../public/img/clinicalogo1.png" alt="img" height="80" width="150">
        </div>
        <div class="informacionmedico">
            <h1>Clinica San Miguel</h1>
            <h4>Comprobante de pago No. {{$c->id}}</h4>
        </div>
    </div> <br><br><br><br><br><br>

    <hr color="black" class="linea">

    <div class="informacionpaciente">
        <p class="fecha">Fecha: {{$c->fecha}}</p>
        <p>Paciente: {{$c->paciente}} {{$c->paciente_paterno}} {{$c->paciente_materno}}</p>
        <p>Medico: {{$c->medico}} {{$c->medico_paterno}}</p>
    </div>

    <!-- Detalle del pago -->
    <table class="tablapago">
        <tr><th>Receta</th><td>{{$c->id_receta}}</td></tr>
        <tr><th>Monto</th><td>${{$c->monto}}</td></tr>
        <tr><th>Cupón</th><td>@if($c->cupon) {{$c->cupon}} ({{$c->porcentaje}}%) @else Sin cupón @endif</td></tr>
        <tr><th>Descuento</th><td>${{$c->descuento}}</td></tr>
        <tr><th>Total pagado</th><td>${{$c->total}}</td></tr>
        <tr><th>Método</th><td>{{ucfirst($c->metodo)}}</td></tr>
    </table>
    @endforeach
</body>
</html>
