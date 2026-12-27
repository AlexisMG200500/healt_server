<table>
    <thead>
        <tr>
            <th>Clave</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Paciente</th>
            <th>Area</th>
            <th>Medico</th>
            <th>Estatus</th>
        </tr>
    </thead>
    <tbody>
        @foreach($consultas as $consulta)
            <tr>
                <td>{{ $consulta->id}}</td>
                <td>{{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($consulta->fecha)->format('H:i') }}</td>
                <td>{{ $consulta->paciente_nombre}} {{ $consulta->paciente_apellido_paterno}} {{ $consulta->paciente_apellido_materno}}</td>
                <td>{{ $consulta->especialidad}}</td>
                <td>{{ $consulta->nombre}} {{ $consulta->apellido_paterno}} {{ $consulta->apellido_materno}}</td>
                <td>{{ $consulta->status}}</td>


            </tr>
        @endforeach
    </tbody>
</table>
