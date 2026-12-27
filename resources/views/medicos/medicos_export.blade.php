<table>
    <thead>
        <tr>
            <th>Clave</th>
            <th>Nombre</th>
            <th>Telefono</th>
            <th>Correo electronico</th>
            <th>Especialidad</th>
            <th>Horario</th>
            <th>Precio consulta</th>
        </tr>
    </thead>
    <tbody>
        @foreach($medicos as $med)
            <tr>
                <td>{{ $med->id}}</td>
                <td>{{ $med->nombre}} {{ $med->apellido_paterno}} {{ $med->apellido_materno}}</td>
                <td>{{ $med->telefono}}</td>
                <td>{{ $med->email}}</td>
                <td>{{ $med->especialidad}}</td>
                <td>{{ $med->hora_entrada}} {{$med->hora_salida}}</td>
                <td>{{ $med->precio_consulta}}</td>

            </tr>
        @endforeach
    </tbody>
</table>
