<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="{{ URL::asset ('Login/css/estilo.css') }}">
    <title>Registro médico</title>
    {{-- Responsivo: en celular los campos ocupan casi todo el ancho --}}
    <style>
      @media (max-width: 576px) {
        .form-wrapper input[type="text"],
        .form-wrapper input[type="file"],
        .form-wrapper input[type="password"],
        .form-wrapper input[type="time"],
        .form-wrapper input[type="number"],
        .form-wrapper select { width: 90%; }
        .form-wrapper p, .form-wrapper h5 { margin-left: 0; }
        .steps li { margin: 10px; }
        #mapa { height: 250px !important; }
      }
    </style>
</head>
<body>
    <div class="container">
        <div class="wrapper">
          <ul class="steps">
            <li class="is-active">Paso 1</li>
            <li>Paso 2</li>
            <li>Paso 3</li>
          </ul>
          <form class="form-wrapper" action="{{route('guardar_medico')}}" method="POST" enctype = 'multipart/form-data'>
            {{csrf_field()}}

            {{-- Errores de validación (por ejemplo, si el correo ya está registrado) --}}
            @if($errors->any())
              <div style="color: red;">
                @foreach($errors->all() as $error)
                  <p>{{$error}}</p>
                @endforeach
              </div>
            @endif

            <fieldset class="section is-active">
              <h3>Información personal</h3>              
              <input type="text" name="nombre" id="nombre" value="{{old('nombre')}}" placeholder="Nombre(s)">


              <input type="text" name="apellido_paterno" id="apellido_paterno" value="{{old('apellido_paterno')}}" placeholder="Apellido paterno">


              <input type="text" name="apellido_materno" id="apellido_materno" value="{{old('apellido_materno')}}" placeholder="Apellido materno">



            <input type="text" name="telefono" id="telefono" placeholder="Teléfono">

            {{-- Con la fecha de nacimiento se calcula la edad --}}
            <p> Fecha de nacimiento: </p>
            <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="{{old('fecha_nacimiento')}}">


            <select name="sexo">
              <option selected="selected"> Selecciona tu sexo</option>
              <option value="F">Femenino</option>
              <option value="M">Masculino</option>
              <option value="Sinvalor">Prefiero no decirlo</option>
            </select>

              <div class="button">Siguiente</div>
            </fieldset>
            <fieldset class="section">
              <h3>Información profesional</h3>

              <select name="id_especialidad">
                <option selected="selected"> Selecciona tu especialidad</option>
                @foreach($especialidades as $especialidad)
                <option value="{{$especialidad->id}}">{{$especialidad->especialidad}}</option>
                @endforeach
              </select>

              <input type="text" name="cedula" id="cedula" placeholder="Número de cédula">

              {{-- Los horarios se registran por día en la sección "Horarios" --}}
              <p> Tus horarios de atención se registran por día en la sección "Horarios" al entrar al sistema. </p>

              <p> Precio de la consulta: </p>
              <input type="number" name="precio_consulta" id="precio_consulta" step="0.01" min="0" value="{{old('precio_consulta')}}" placeholder="Precio de la consulta">

              <p>Dirección de la clínica</p>
              <div style="position: relative;">
                <input type="text" name="direccion" id="direccion" value="{{old('direccion')}}" placeholder="Escribe la dirección y elige una sugerencia" autocomplete="off">
                <ul id="sugerencias" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; list-style: none; margin: 0; padding: 0; background: #fff; border: 1px solid #ccc; max-height: 220px; overflow-y: auto;"></ul>
              </div>

              {{-- Consultorio o piso: el mapa no lo sabe, se escribe a mano --}}
              <input type="text" name="numero_interior" id="numero_interior" value="{{old('numero_interior')}}" placeholder="Número interior / consultorio (opcional)">

              {{-- El municipio se elige solo al buscar en el mapa (se puede cambiar) --}}
              <select name="id_municipio" id="id_municipio">
                <option value="">Selecciona tu municipio</option>
                @foreach($municipios as $municipio)
                <option value="{{$municipio->id}}" {{old('id_municipio') == $municipio->id ? 'selected' : ''}}>{{$municipio->municipio}}</option>
                @endforeach
              </select>

              <p>Ubicación de la clínica (haz clic en el mapa o arrastra el marcador)</p>
              <div id="mapa" style="width: 100%; height: 300px; margin-bottom: 10px;"></div>
              <input type="hidden" name="latitud" id="latitud" value="{{old('latitud')}}">
              <input type="hidden" name="longitud" id="longitud" value="{{old('longitud')}}">

              <div class="button">Siguiente</div>
            </fieldset>

            <fieldset class="section">
              <h3>Perfil</h3>

              <h5> Foto de peril:</h5>
              <input type="file" name="foto" id="foto" >

              <input type="text" name="email" id="email" value="{{old('email')}}" placeholder="Correo electronico">

              <input type="password" name="password" id="password" placeholder="Contraseña">

              <button type="submit"  value="Registrarse">Registro</button>
            </fieldset>
          </form>
        </div>
      </div>
      <script src="{{ URL::asset ('Login/js/app.js') }}"></script>

      {{-- Mapa de Google: el código está en public/js/mapa.js --}}
      @include('partials.mapa_google')
</body>
</html>
