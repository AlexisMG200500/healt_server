<table>
    <thead>
        <tr>
            <th>Clave</th>
            <th>Nombre</th>
            <th>Sexo</th>
            <th>Tipo sangre</th>
            <th>Telefono</th>
            <th>Correo electronico</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pacientes as $pac)
            <tr>
                <td>{{ $pac->id}}</td>
                <td>{{ $pac->nombre}} {{ $pac->apellido_paterno}} {{ $pac->apellido_materno}}</td>
                <td>{{ $pac->sexo}}</td>
                <td>{{ $pac->tipo_sangre}}</td>
                <td>{{ $pac->telefono}}</td>
                <td>{{ $pac->email}}</td>
            </tr>
        @endforeach
    </tbody>
</table>
