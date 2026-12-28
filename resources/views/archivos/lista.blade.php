{{-- Estudios y archivos de la consulta (fase 11). Se incluye en ver_consulta y modificar_consulta --}}
<h4 class="mt-4">Estudios y archivos</h4>
@include('partials.mensajes')

<div class="table-responsive">
<table class="table">
    <thead class="text-primary">
        <th>Archivo</th>
        <th>Fecha</th>
        <th>Opciones</th>
    </thead>
    <tbody>
        @forelse($archivos as $archivo)
        <tr>
            <td><a href="{{asset('storage/'.$archivo->ruta)}}" target="_blank">{{$archivo->nombre}}</a></td>
            <td>{{$archivo->created_at}}</td>
            <td>
                {{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
                <a href="{{route('archivo_borrar',['id' => $archivo->id])}}" class="btn btn-danger btn-sm"
                    onclick="return confirm('¿Borrar el archivo?')">Borrar</a>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3">La consulta no tiene archivos</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

{{-- Roles --}} @if(in_array(session('sessiontipo'), ['administrador','medico']))
<form action="{{route('archivo_guardar')}}" method="POST" enctype="multipart/form-data">
    {{csrf_field()}}
    <input type="hidden" name="id_consulta" value="{{$consulta[0]->id}}">
    <div class="form-group">
        <label>Subir archivo (pdf, jpg, png - máx. 5 MB)</label>
        <input type="file" name="archivo" class="form-control-file">
        @if($errors->first('archivo'))
        <p class="text-danger">{{$errors->first('archivo')}}</p>
        @endif
    </div>
    <input type="submit" value="Subir archivo" class="btn btn-primary">
</form>
@endif
