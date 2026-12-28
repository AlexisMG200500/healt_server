{{-- Scripts del mapa de Google (va después del div#mapa y de los campos de dirección) --}}
<script src="{{ URL::asset('js/mapa.js') }}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places,geocoding&language=es&region=MX&loading=async&callback=iniciarMapa" async defer></script>
