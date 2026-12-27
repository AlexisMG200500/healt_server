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


              <select name="localidad">
                <option selected="selected"> Selecciona una localidad</option>
                <option value="La concepción">1. La concepción</option>
                <option value="San Francisco">2. San Francisco</option>
                <option value="Barrio de Guadalupe">3. Barrio de Guadalupe</option>
                <option value="San Juan">4. San Juan</option>
                <option value="San Isidro">5. San Isidro</option>
                <option value="San Lucas">6. San Lucas</option>
                <option value="La Magdalena">7. La Magdalena</option>
                <option value="Santa María">8. Santa María</option>
                <option value="San Miguel">9. San Miguel</option>
                <option value="San Nicolás">10. San Nicolás</option>
                <option value="San Pedro y San Pablo">11. San Pedro y San Pablo</option>
                <option value="Santiago">12. Santiago</option>
                <option value="Santa Juanita">13. Santa Juanita</option>
              </select>

            <input type="text" name="telefono" id="telefono" placeholder="Teléfono">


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

              <p> Hora de inicio de servicio: </p>
              <input type="time" name="hora_entrada" id="horarioi" >

              <p> Hora de término de servicio: </p>
              <input type="time" name="hora_salida" id="horariof" >

              <p> Precio de la consulta: </p>
              <input type="number" name="precio_consulta" id="precio_consulta" step="0.01" min="0" value="{{old('precio_consulta')}}" placeholder="Precio de la consulta">

              <p>Dirección de la clinica</p>
              <div style="position: relative;">
                <input type="text" name="direccion_clinica" id="direccion_clinica" placeholder="Escribe la dirección y elige una sugerencia" autocomplete="off">
                <ul id="sugerencias" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; list-style: none; margin: 0; padding: 0; background: #fff; border: 1px solid #ccc; max-height: 220px; overflow-y: auto;"></ul>
              </div>

              <p>Ubicación de la clínica (haz clic en el mapa o arrastra el marcador)</p>
              <div id="mapa" style="width: 100%; height: 300px; margin-bottom: 10px;"></div>
              <input type="hidden" name="latitud" id="latitud">
              <input type="hidden" name="longitud" id="longitud">
              <input type="hidden" name="calle" id="calle">
              <input type="hidden" name="numero_exterior" id="numero_exterior">
              <input type="hidden" name="numero_interior" id="numero_interior">
              <input type="hidden" name="colonia" id="colonia">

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

      <script>
        var mapa;
        var marcador;
        var geocoder;
        var centroInicial = { lat: 19.2826440, lng: -99.6556650 }; // Toluca
        var tokenSesion;
        var esperaTecleo;

        function iniciarMapa() {
          mapa = new google.maps.Map(document.getElementById('mapa'), {
            center: centroInicial,
            zoom: 13
          });

          marcador = new google.maps.Marker({
            position: centroInicial,
            map: mapa,
            draggable: true
          });

          geocoder = new google.maps.Geocoder();
          tokenSesion = new google.maps.places.AutocompleteSessionToken();

          guardarPosicion(marcador.getPosition());

          // Clic en el mapa: mueve el marcador y llena la dirección
          mapa.addListener('click', function (e) {
            marcador.setPosition(e.latLng);
            guardarPosicion(e.latLng);

            if (e.placeId) {
              // Se hizo clic sobre un lugar del mapa (negocio, clínica, etc.)
              e.stop();
              direccionDeLugar(e.placeId);
            } else {
              direccionDeCoordenadas(e.latLng);
            }
          });

          // Al soltar el marcador después de arrastrarlo
          marcador.addListener('dragend', function (e) {
            guardarPosicion(e.latLng);
            direccionDeCoordenadas(e.latLng);
          });
        }

        function guardarPosicion(posicion) {
          document.getElementById('latitud').value = posicion.lat().toFixed(7);
          document.getElementById('longitud').value = posicion.lng().toFixed(7);
        }

        function moverMarcador(posicion) {
          marcador.setPosition(posicion);
          mapa.setCenter(posicion);
          mapa.setZoom(17);
          guardarPosicion(posicion);
        }

        // ---------- Partes del domicilio (calle, número, colonia) ----------

        // Google regresa la dirección en partes; aquí se toman las que se guardan.
        // Funciona con Places (longText / types) y con Geocoding (long_name / types).
        function llenarDomicilio(componentes) {
          var domicilio = { calle: '', numero_exterior: '', numero_interior: '', colonia: '' };
          var colonias = {};

          (componentes || []).forEach(function (parte) {
            var texto = parte.longText || parte.long_name;
            var tipos = parte.types;

            if (tipos.indexOf('route') !== -1) domicilio.calle = texto;
            if (tipos.indexOf('street_number') !== -1) domicilio.numero_exterior = texto;
            if (tipos.indexOf('subpremise') !== -1) domicilio.numero_interior = texto;
            tipos.forEach(function (tipo) { colonias[tipo] = colonias[tipo] || texto; });
          });

          // La colonia: primero la más precisa (Google a veces manda también la manzana)
          domicilio.colonia = colonias['neighborhood'] || colonias['sublocality_level_1'] || colonias['sublocality'] || '';

          document.getElementById('calle').value = domicilio.calle;
          document.getElementById('numero_exterior').value = domicilio.numero_exterior;
          document.getElementById('numero_interior').value = domicilio.numero_interior;
          document.getElementById('colonia').value = domicilio.colonia;
        }

        // ---------- Del mapa a la dirección ----------

        function direccionDeLugar(placeId) {
          numeroBusqueda++;
          var lugar = new google.maps.places.Place({ id: placeId });
          lugar.fetchFields({ fields: ['displayName', 'formattedAddress', 'addressComponents'] }).then(function () {
            document.getElementById('direccion_clinica').value = lugar.displayName + ', ' + lugar.formattedAddress;
            llenarDomicilio(lugar.addressComponents);
          });
        }

        var numeroBusqueda = 0;
        var geocodingDisponible = true;

        function direccionDeCoordenadas(posicion) {
          // Sirve para ignorar respuestas viejas si el usuario da varios clics seguidos
          var miBusqueda = ++numeroBusqueda;

          if (!geocodingDisponible) {
            direccionDelLugarCercano(posicion, miBusqueda);
            return;
          }

          geocoder.geocode({ location: posicion }, function (resultados, estado) {
            if (estado === 'REQUEST_DENIED') geocodingDisponible = false;
            if (miBusqueda !== numeroBusqueda) return;

            if (estado === 'OK' && resultados[0]) {
              document.getElementById('direccion_clinica').value = resultados[0].formatted_address;
              llenarDomicilio(resultados[0].address_components);
            } else {
              // Geocoding no disponible: se usa la dirección del lugar más cercano (Places New)
              direccionDelLugarCercano(posicion, miBusqueda);
            }
          });
        }

        function direccionDelLugarCercano(posicion, miBusqueda) {
          google.maps.places.Place.searchNearby({
            fields: ['formattedAddress', 'addressComponents'],
            locationRestriction: { center: posicion, radius: 300 },
            maxResultCount: 1,
            rankPreference: google.maps.places.SearchNearbyRankPreference.DISTANCE,
            language: 'es'
          }).then(function (respuesta) {
            if (miBusqueda !== numeroBusqueda) return;

            if (respuesta.places.length) {
              document.getElementById('direccion_clinica').value = respuesta.places[0].formattedAddress;
              llenarDomicilio(respuesta.places[0].addressComponents);
            } else {
              console.warn('No se encontró una dirección cerca de ese punto');
            }
          }).catch(function (error) {
            console.warn('No se pudo obtener la dirección', error);
          });
        }

        // ---------- Autocompletado de la dirección ----------

        var campoDireccion = document.getElementById('direccion_clinica');
        var listaSugerencias = document.getElementById('sugerencias');

        campoDireccion.addEventListener('input', function () {
          clearTimeout(esperaTecleo);
          var texto = campoDireccion.value.trim();

          // Si escribe a mano, se borran las partes hasta que elija una sugerencia
          llenarDomicilio([]);

          if (texto.length < 3 || !mapa) {
            ocultarSugerencias();
            return;
          }

          // Espera a que el usuario deje de escribir para no pedir de más
          esperaTecleo = setTimeout(function () {
            buscarSugerencias(texto);
          }, 300);
        });

        function buscarSugerencias(texto) {
          google.maps.places.AutocompleteSuggestion.fetchAutocompleteSuggestions({
            input: texto,
            sessionToken: tokenSesion,
            includedRegionCodes: ['mx'],
            locationBias: mapa.getCenter(),
            language: 'es'
          }).then(function (respuesta) {
            mostrarSugerencias(respuesta.suggestions);
          }).catch(function (error) {
            console.warn('Error en el autocompletado', error);
          });
        }

        function mostrarSugerencias(sugerencias) {
          listaSugerencias.innerHTML = '';

          if (!sugerencias.length) {
            ocultarSugerencias();
            return;
          }

          sugerencias.forEach(function (sugerencia) {
            var prediccion = sugerencia.placePrediction;
            var item = document.createElement('li');
            item.textContent = prediccion.text.toString();
            item.style.padding = '8px 10px';
            item.style.cursor = 'pointer';
            item.style.borderBottom = '1px solid #eee';
            item.addEventListener('mouseover', function () { item.style.background = '#f0f0f0'; });
            item.addEventListener('mouseout', function () { item.style.background = '#fff'; });
            item.addEventListener('mousedown', function (e) {
              e.preventDefault();
              seleccionarSugerencia(prediccion);
            });
            listaSugerencias.appendChild(item);
          });

          listaSugerencias.style.display = 'block';
        }

        function seleccionarSugerencia(prediccion) {
          ocultarSugerencias();
          campoDireccion.value = prediccion.text.toString();

          var lugar = prediccion.toPlace();
          lugar.fetchFields({ fields: ['formattedAddress', 'location', 'addressComponents'] }).then(function () {
            moverMarcador(lugar.location);
            llenarDomicilio(lugar.addressComponents);
            // Se termina la sesión del autocompletado y se empieza otra
            tokenSesion = new google.maps.places.AutocompleteSessionToken();
          });
        }

        function ocultarSugerencias() {
          listaSugerencias.style.display = 'none';
          listaSugerencias.innerHTML = '';
        }

        campoDireccion.addEventListener('blur', ocultarSugerencias);

        // Que Enter no envíe el formulario mientras se escribe la dirección
        campoDireccion.addEventListener('keydown', function (e) {
          if (e.key === 'Enter') {
            e.preventDefault();
          }
        });

        // El mapa está en un paso oculto: al cambiar de paso se vuelve a centrar
        $('.form-wrapper .button').click(function () {
          setTimeout(function () {
            if (mapa && marcador) {
              mapa.setCenter(marcador.getPosition());
            }
          }, 100);
        });
      </script>
      <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places,geocoding&language=es&region=MX&loading=async&callback=iniciarMapa" async defer></script>
</body>
</html>
