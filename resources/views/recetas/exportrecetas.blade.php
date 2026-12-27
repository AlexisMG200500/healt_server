<table>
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
        @foreach($recetas as $rec)
            <tr>
                <td>{{ $rec->id}}</td>
                <td>{{ $rec->fecha}}</td>
                <td>{{ $rec->paciente}} {{ $rec->paciente_paterno}}</td>
                <td>{{ $rec->medico}} {{ $rec->medico_paterno}}</td>
                <td>{{ $rec->id_consulta}}</td>
                <td>{{ $rec->costo_consulta}}</td>
                <td>{{ $rec->costo_adicional}}</td>
                <td>{{ $rec->total}}</td>
            </tr>
        @endforeach
    </tbody>
</table>
