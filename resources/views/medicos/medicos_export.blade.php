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
        @php $dias = [1=>'Lun', 2=>'Mar', 3=>'Mié', 4=>'Jue', 5=>'Vie', 6=>'Sáb', 7=>'Dom']; @endphp
        @foreach($medicos as $med)
            <tr>
                <td>{{ $med->id}}</td>
                <td>{{ $med->nombre}} {{ $med->apellido_paterno}} {{ $med->apellido_materno}}</td>
                <td>{{ $med->telefono}}</td>
                <td>{{ $med->email}}</td>
                <td>{{ $med->especialidad}}</td>
                <td>
                    {{-- Horarios por dia (tabla horarios_medico) --}}
                    @foreach(($horarios[$med->id] ?? []) as $h)
                      {{ $dias[$h->dia_semana] ?? '' }} {{ substr($h->hora_inicio,0,5) }}-{{ substr($h->hora_fin,0,5) }} 
                    @endforeach
                </td>
                <td>{{ $med->precio_consulta}}</td>

            </tr>
        @endforeach
    </tbody>
</table>
