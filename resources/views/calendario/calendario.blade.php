@extends('plantilla')

@section('contenido')
<!-- Los estilos del calendario estan en public/css/responsivo.css (seccion Calendario) -->
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <!-- Encabezado: mes anterior, mes actual y mes siguiente -->
        <div class="card-header card-header-primary calendario-titulo">
          <a href="{{ asset('/calendario_mes/') }}/<?= $data['last']; ?>" title="Mes anterior">
            <i class="material-icons">chevron_left</i>
          </a>
          <div>
            <h4 class="card-title">CALENDARIO DE CONSULTAS</h4>
            <p class="card-category"><?= $mespanish; ?> <?= $data['year']; ?></p>
          </div>
          <a href="{{ asset('/calendario_mes/') }}/<?= $data['next']; ?>" title="Mes siguiente">
            <i class="material-icons">chevron_right</i>
          </a>
        </div>
        <div class="card-body">
          <!-- En celular el mes se desliza de lado -->
          <div class="calendario-scroll">
            <div class="calendario-grid">
              <!-- Nombres de los dias -->
              <div class="cal-semana">
                <div class="cal-header">Lunes</div>
                <div class="cal-header">Martes</div>
                <div class="cal-header">Miercoles</div>
                <div class="cal-header">Jueves</div>
                <div class="cal-header">Viernes</div>
                <div class="cal-header">Sabado</div>
                <div class="cal-header">Domingo</div>
              </div>
              <!-- inicio de semana -->
              @foreach ($data['calendar'] as $weekdata)
                <div class="cal-semana">
                  <!-- ciclo de dia por semana -->
                  @foreach ($weekdata['datos'] as $dayweek)
                    @if ($dayweek['mes']==$mes)
                      <div class="cal-dia {{ $dayweek['fecha'] == date('Y-m-d') ? 'cal-hoy' : '' }}">
                        <div class="cal-numero">{{ $dayweek['dia'] }}</div>
                        <!-- registros del dia: si son muchos se hace scroll dentro del cuadro -->
                        <div class="cal-registros">
                          <!-- consultas -->
                          @foreach ($dayweek['consulta'] as $event)
                            @php $nombre = $event->paciente_nombre.' '.$event->paciente_apellido_paterno.' '.$event->paciente_apellido_materno; @endphp
                            <a class="badge badge-primary cal-item" href="{{ asset('/evento_detalles/') }}/{{ $event->id }}"
                               title="{{ $nombre }} - {{ \Carbon\Carbon::parse($event->fecha)->format('d/m/Y H:i') }}">
                              {{ \Carbon\Carbon::parse($event->fecha)->format('H:i') }} {{ $nombre }}
                            </a>
                          @endforeach
                          <!-- eventos del calendario -->
                          @foreach ($dayweek['evento'] as $ev)
                            <span class="badge badge-warning cal-item"
                                  title="{{ $ev->titulo }} - {{ \Carbon\Carbon::parse($ev->fecha_inicio)->format('d/m/Y H:i') }}">
                              {{ \Carbon\Carbon::parse($ev->fecha_inicio)->format('H:i') }} {{ $ev->titulo }}
                            </span>
                          @endforeach
                        </div>
                      </div>
                    @else
                      <!-- dia de otro mes -->
                      <div class="cal-dia cal-dia-off">
                        <div class="cal-numero">{{ $dayweek['dia'] }}</div>
                      </div>
                    @endif
                  @endforeach
                </div>
              @endforeach
            </div>
          </div>
          <!-- Colores -->
          <p class="cal-leyenda">
            <span class="badge badge-primary">Consulta</span>
            <span class="badge badge-warning">Evento</span>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
@stop
