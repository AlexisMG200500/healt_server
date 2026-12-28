// Mapa de Google para elegir una dirección (médicos y pacientes).
// La vista debe tener: div#mapa, input#direccion, ul#sugerencias,
// inputs #latitud y #longitud. Opcional: select name="id_municipio" (se elige solo).

var mapa;
var marcador;
var geocoder;
var centroInicial = { lat: 19.2826440, lng: -99.6556650 }; // Toluca
var tokenSesion;
var esperaTecleo;

function iniciarMapa() {
  // Si el médico ya tiene latitud y longitud guardadas, el mapa empieza ahí
  var latGuardada = parseFloat(document.getElementById('latitud').value);
  var lngGuardada = parseFloat(document.getElementById('longitud').value);
  var zoomInicial = 13;
  if (!isNaN(latGuardada) && !isNaN(lngGuardada)) {
    centroInicial = { lat: latGuardada, lng: lngGuardada };
    zoomInicial = 17;
  }

  mapa = new google.maps.Map(document.getElementById('mapa'), {
    center: centroInicial,
    zoom: zoomInicial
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
  ponerValor('latitud', posicion.lat().toFixed(7));
  ponerValor('longitud', posicion.lng().toFixed(7));
}

function moverMarcador(posicion) {
  marcador.setPosition(posicion);
  mapa.setCenter(posicion);
  mapa.setZoom(17);
  guardarPosicion(posicion);
}

// ---------- Llenar los campos del formulario ----------

// Quita acentos y mayúsculas para comparar nombres ("Tolúca" = "toluca")
function normalizar(texto) {
  return (texto || '').toString().normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
}

// Pone el valor en el campo solo si existe en la vista.
// Si es un select, elige la opción con ese nombre (si no hay ninguna, no cambia).
function ponerValor(id, valor) {
  var campo = document.getElementById(id);
  if (!campo) return;

  if (campo.tagName === 'SELECT') {
    for (var i = 0; i < campo.options.length; i++) {
      var opcion = campo.options[i];
      if (valor && (normalizar(opcion.text) === normalizar(valor) || normalizar(opcion.value) === normalizar(valor))) {
        campo.selectedIndex = i;
        return true;
      }
    }
  } else {
    campo.value = valor;
  }

  // Para que la etiqueta flotante de la plantilla no tape el texto
  var grupo = campo.closest('.form-group');
  if (grupo) {
    if (campo.value !== '') grupo.classList.add('is-filled');
    else grupo.classList.remove('is-filled');
  }
}

// Google regresa la dirección en partes; aquí solo se toma el municipio.
// Funciona con Places (longText / types) y con Geocoding (long_name / types).
function llenarDomicilio(componentes) {
  var partes = {};

  (componentes || []).forEach(function (parte) {
    var texto = parte.longText || parte.long_name;
    parte.types.forEach(function (tipo) { partes[tipo] = partes[tipo] || texto; });
  });

  // En México el municipio viene como administrative_area_level_2
  var municipio = partes['administrative_area_level_2'] || partes['locality'] || '';
  var selectMunicipio = document.querySelector('select[name="id_municipio"]');
  if (selectMunicipio && municipio) {
    if (!selectMunicipio.id) selectMunicipio.id = 'id_municipio';
    // Si el municipio no está en la lista, se prueba con la localidad
    if (!ponerValor(selectMunicipio.id, municipio) && partes['locality']) {
      ponerValor(selectMunicipio.id, partes['locality']);
    }
  }
}

// ---------- Del mapa a la dirección ----------

function direccionDeLugar(placeId) {
  numeroBusqueda++;
  var lugar = new google.maps.places.Place({ id: placeId });
  lugar.fetchFields({ fields: ['displayName', 'formattedAddress', 'addressComponents'] }).then(function () {
    ponerValor('direccion', lugar.displayName + ', ' + lugar.formattedAddress);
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
      ponerValor('direccion', resultados[0].formatted_address);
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
      ponerValor('direccion', respuesta.places[0].formattedAddress);
      llenarDomicilio(respuesta.places[0].addressComponents);
    } else {
      console.warn('No se encontró una dirección cerca de ese punto');
    }
  }).catch(function (error) {
    console.warn('No se pudo obtener la dirección', error);
  });
}

// ---------- Autocompletado de la dirección ----------

var campoDireccion = document.getElementById('direccion');
var listaSugerencias = document.getElementById('sugerencias');

campoDireccion.addEventListener('input', function () {
  clearTimeout(esperaTecleo);
  var texto = campoDireccion.value.trim();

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
  ponerValor('direccion', prediccion.text.toString());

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

// En el registro el mapa está en un paso oculto: al cambiar de paso se vuelve a centrar
document.querySelectorAll('.form-wrapper .button').forEach(function (boton) {
  boton.addEventListener('click', function () {
    setTimeout(function () {
      if (mapa && marcador) {
        mapa.setCenter(marcador.getPosition());
      }
    }, 100);
  });
});
