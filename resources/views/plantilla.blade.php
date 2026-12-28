
<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="{{URL::asset ('Plantilla/assets/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ URL::asset ('Plantilla/assets/img/favicon.png') }}">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>
    Administración
  </title>
  <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
  <!-- CSS Files -->
  <link href="{{URL::asset ('Plantilla/assets/css/material-dashboard.css?v=2.1.2') }}" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link href="{{URL::asset ('Plantilla/assets/demo/demo.css') }}" rel="stylesheet" />
  <!-- Estilos propios que se repetian en varias vistas -->
  <link href="{{URL::asset ('css/estilos.css') }}" rel="stylesheet" />
  <!-- Estilos para celular y tablet -->
  <link href="{{URL::asset ('css/responsivo.css') }}" rel="stylesheet" />

  <script src="{{URL::asset ('Modulos/jquery-3.6.0.min.js') }}"></script>
  <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
</head>

<body class="">
  <div class="wrapper ">
    <div class="sidebar" data-color="purple" data-background-color="white" data-image="../Plantilla/assets/img/sidebar-1.jpg">
      <div class="logo"><a href="#" class="simple-text logo-normal">
          <img src="{{ asset ('Login/images/clinicalogo.png') }}" alt="IMG" height="150" width="150">
        </a></div>
        
      <div class="sidebar-wrapper">
        <ul class="nav">
        <?php $sessiontipom = session('sessiontipom'); ?>
        <?php $sessiontipou = session('sessiontipo'); ?>
          {{-- Menu por secciones: cada titulo abre/cierra su grupo, solo se abre el de la pagina actual --}}
          {{-- Menu del paciente --}}
          @if($sessiontipou == 'paciente')
          <?php $abrir = request()->routeIs('principal', 'consulta_medicos', 'consulta_alta', 'mi_perfil'); ?>
          <li class="menu-seccion">
            <a class="menu-seccion-titulo {{ $abrir ? '' : 'collapsed' }}" href="#pac_inicio">Inicio <b class="caret"></b></a>
            <div class="menu-seccion-lista" id="pac_inicio" @if(!$abrir) style="display:none" @endif>
              <ul class="nav">
                <li class="nav-item active {{ request()->routeIs('principal') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('principal')}}">
                    <i class="material-icons">home</i>
                    <p>Inicio</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('consulta_medicos') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('consulta_medicos')}}">
                    <i class="material-icons">person</i>
                    <p>Médicos y consultorios</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <?php $abrir = request()->routeIs('reporte_consultas', 'ver_consulta', 'modificar_consulta', '*receta*', '*antecedente*', 'encuesta_covid'); ?>
          <li class="menu-seccion">
            <a class="menu-seccion-titulo {{ $abrir ? '' : 'collapsed' }}" href="#pac_salud">Mi salud <b class="caret"></b></a>
            <div class="menu-seccion-lista" id="pac_salud" @if(!$abrir) style="display:none" @endif>
              <ul class="nav">
                <li class="nav-item active {{ request()->routeIs('reporte_consultas') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_consultas')}}">
                    <i class="material-icons">dashboard</i>
                    <p>Mis consultas</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_recetas') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_recetas')}}">
                    <i class="material-icons">receipt</i>
                    <p>Mis recetas</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('antecedentes') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('antecedentes', session('sessionidusuario'))}}">
                    <i class="material-icons">history</i>
                    <p>Mi historial clínico</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('encuesta_covid') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{ route ('encuesta_covid') }}">
                    <i class="material-icons">dashboard</i>
                    <p>Encuesta Covid</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          @endif

          {{-- Menu del medico --}}
          @if($sessiontipou == 'medico')
          <?php $abrir = request()->routeIs('perfil', '*horario*', 'calendario*', 'evento_*'); ?>
          <li class="menu-seccion">
            <a class="menu-seccion-titulo {{ $abrir ? '' : 'collapsed' }}" href="#med_consultorio">Mi consultorio <b class="caret"></b></a>
            <div class="menu-seccion-lista" id="med_consultorio" @if(!$abrir) style="display:none" @endif>
              <ul class="nav">
                <li class="nav-item active {{ request()->routeIs('perfil') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('perfil')}}">
                    <i class="material-icons">person</i>
                    <p>Mi perfil</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('horarios') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('horarios', session('sessionidmedico'))}}">
                    <i class="material-icons">schedule</i>
                    <p>Mis horarios</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('calendario') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route ('calendario')}}">
                    <i class="material-icons">content_paste</i>
                    <p>Calendario</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('evento_formulario') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('evento_formulario')}}">
                    <i class="material-icons">event</i>
                    <p>Nuevo evento</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <?php $abrir = request()->routeIs('reporte_consultas', 'ver_consulta', 'modificar_consulta', 'consulta_alta', '*receta*', 'consulta_usuarios', '*paciente*', '*usuario*', 'antecedentes', '*antecedente*', '*medicamento*'); ?>
          <li class="menu-seccion">
            <a class="menu-seccion-titulo {{ $abrir ? '' : 'collapsed' }}" href="#med_atencion">Atención <b class="caret"></b></a>
            <div class="menu-seccion-lista" id="med_atencion" @if(!$abrir) style="display:none" @endif>
              <ul class="nav">
                <li class="nav-item active {{ request()->routeIs('reporte_consultas') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_consultas')}}">
                    <i class="material-icons">dashboard</i>
                    <p>Mis consultas</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_recetas') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_recetas')}}">
                    <i class="material-icons">receipt</i>
                    <p>Recetas</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('consulta_usuarios') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('consulta_usuarios')}}">
                    <i class="material-icons">people</i>
                    <p>Pacientes</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_medicamentos') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_medicamentos')}}">
                    <i class="material-icons">medication</i>
                    <p>Medicamentos</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          @endif

          {{-- Menu del administrador: ve todo --}}
          @if($sessiontipou == 'administrador')
          <?php $abrir = request()->routeIs('*medicos*', '*horario*', 'consulta_usuarios', '*paciente*', '*usuario*', 'antecedentes', '*antecedente*'); ?>
          <li class="menu-seccion">
            <a class="menu-seccion-titulo {{ $abrir ? '' : 'collapsed' }}" href="#adm_personas">Personas <b class="caret"></b></a>
            <div class="menu-seccion-lista" id="adm_personas" @if(!$abrir) style="display:none" @endif>
              <ul class="nav">
                <li class="nav-item active {{ request()->routeIs('consulta_medicos') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('consulta_medicos')}}">
                    <i class="material-icons">person</i>
                    <p>Médicos y consultorios</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_horarios') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_horarios')}}">
                    <i class="material-icons">schedule</i>
                    <p>Horarios de médicos</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('consulta_usuarios') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('consulta_usuarios')}}">
                    <i class="material-icons">people</i>
                    <p>Pacientes</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <?php $abrir = request()->routeIs('reporte_consultas', 'consulta_alta', '*_consulta', 'consultas_*', 'calendario*', 'evento_*', '*receta*', '*pago*'); ?>
          <li class="menu-seccion">
            <a class="menu-seccion-titulo {{ $abrir ? '' : 'collapsed' }}" href="#adm_consultas">Consultas <b class="caret"></b></a>
            <div class="menu-seccion-lista" id="adm_consultas" @if(!$abrir) style="display:none" @endif>
              <ul class="nav">
                <li class="nav-item active {{ request()->routeIs('reporte_consultas') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_consultas')}}">
                    <i class="material-icons">dashboard</i>
                    <p>Consultas</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('calendario') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route ('calendario')}}">
                    <i class="material-icons">content_paste</i>
                    <p>Calendario</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('evento_formulario') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('evento_formulario')}}">
                    <i class="material-icons">event</i>
                    <p>Nuevo evento</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_recetas') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_recetas')}}">
                    <i class="material-icons">receipt</i>
                    <p>Recetas</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_pagos') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_pagos')}}">
                    <i class="material-icons">payments</i>
                    <p>Pagos</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <?php $abrir = request()->routeIs('*medicamento*', '*tipo_sangre*', '*tipos_sangre*', '*cupon*', '*especialidad*', 'reporte_especialidades', '*municipio*', '*status*'); ?>
          <li class="menu-seccion">
            <a class="menu-seccion-titulo {{ $abrir ? '' : 'collapsed' }}" href="#adm_catalogos">Catálogos <b class="caret"></b></a>
            <div class="menu-seccion-lista" id="adm_catalogos" @if(!$abrir) style="display:none" @endif>
              <ul class="nav">
                <li class="nav-item active {{ request()->routeIs('reporte_medicamentos') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_medicamentos')}}">
                    <i class="material-icons">medication</i>
                    <p>Medicamentos</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_tipos_sangre') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_tipos_sangre')}}">
                    <i class="material-icons">opacity</i>
                    <p>Tipos de sangre</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_cupones') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_cupones')}}">
                    <i class="material-icons">local_offer</i>
                    <p>Cupones</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_especialidades') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_especialidades')}}">
                    <i class="material-icons">medical_services</i>
                    <p>Especialidades</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_municipios') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_municipios')}}">
                    <i class="material-icons">place</i>
                    <p>Municipios</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_status') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_status')}}">
                    <i class="material-icons">fact_check</i>
                    <p>Estatus de consulta</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <?php $abrir = request()->routeIs('encuesta_covid', '*encuesta*', '*pregunta*'); ?>
          <li class="menu-seccion">
            <a class="menu-seccion-titulo {{ $abrir ? '' : 'collapsed' }}" href="#adm_encuesta">Encuesta COVID <b class="caret"></b></a>
            <div class="menu-seccion-lista" id="adm_encuesta" @if(!$abrir) style="display:none" @endif>
              <ul class="nav">
                <li class="nav-item active {{ request()->routeIs('encuesta_covid') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{ route ('encuesta_covid') }}">
                    <i class="material-icons">dashboard</i>
                    <p>Encuesta Covid</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_encuestas') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_encuestas')}}">
                    <i class="material-icons">assignment</i>
                    <p>Reporte encuestas</p>
                  </a>
                </li>
                <li class="nav-item active {{ request()->routeIs('reporte_preguntas') ? 'actual' : '' }}">
                  <a class="nav-link" href="{{route('reporte_preguntas')}}">
                    <i class="material-icons">help</i>
                    <p>Preguntas encuesta</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          @endif
        </ul>
      </div>
    </div>
    <div class="main-panel">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg navbar-transparent navbar-absolute fixed-top ">
        <div class="container-fluid">
          <div class="navbar-wrapper">
            <a class="navbar-brand" href="javascript:;">HEALTH SERVER </a>
          </div>
          <button class="navbar-toggler" type="button" data-toggle="collapse" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
            <span class="sr-only">Toggle navigation</span>
            <span class="navbar-toggler-icon icon-bar"></span>
            <span class="navbar-toggler-icon icon-bar"></span>
            <span class="navbar-toggler-icon icon-bar"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-end">
            <!-- El JS de la plantilla busca este form para armar el menu en celular -->
            <form class="navbar-form"></form>
            <?php
              // Quien esta logueado (el medico guarda su nombre en sessionmedico, los demas en sessionnombre)
              $nombreLogueado = session('sessionmedico') != '' ? session('sessionmedico') : session('sessionnombre');
              $roles = ['paciente' => 'Paciente', 'medico' => 'Médico', 'administrador' => 'Administrador'];
              $rolLogueado = $roles[$sessiontipou] ?? '';
              // El medico tiene su perfil en /perfil, los demas en /mi_perfil
              $urlPerfil = $sessiontipou == 'medico' ? route('perfil') : url('mi_perfil');
            ?>
            <ul class="navbar-nav">
              <li class="nav-item dropdown">
                <a class="nav-link" href="" id="navbarDropdownProfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="material-icons">person</i>
                  <span class="usuario-nombre">{{ $nombreLogueado }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownProfile">
                  <!-- Datos del usuario logueado -->
                  <div class="usuario-datos">
                    <strong>{{ $nombreLogueado }}</strong><br>
                    <small>{{ $rolLogueado }}</small>
                  </div>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="{{ $urlPerfil }}">Mi perfil</a>
                  <a class="dropdown-item" href="{{route('cerrar_sesion')}}">Cerrar Sesión</a>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <!-- End Navbar -->
      <!-- Contenido -->
      <div class="content">
        @yield('contenido')
        


      </div>
      <!-- Final de contenido -->

      <footer class="footer">

      </footer>
    </div>
  </div>

  <!--   Core JS Files   -->
  <script src="{{ URL::asset ('Plantilla/assets/js/core/jquery.min.js') }}"></script>
  <script src="{{ URL::asset ('Plantilla/assets/js/core/popper.min.js') }}"></script>
  <script src="{{ URL::asset ('Plantilla/assets/js/core/bootstrap-material-design.min.js') }}"></script>
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
  <!-- Plugin for the momentJs  -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/moment.min.js') }}"></script>
  <!--  Plugin for Sweet Alert -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/sweetalert2.js') }}"></script>
  <!-- Forms Validations Plugin -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/jquery.validate.min.js') }}"></script>
  <!-- Plugin for the Wizard, full documentation here: https://github.com/VinceG/twitter-bootstrap-wizard -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/jquery.bootstrap-wizard.js') }}"></script>
  <!--  Plugin for Select, full documentation here: http://silviomoreto.github.io/bootstrap-select -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/bootstrap-selectpicker.js') }}"></script>
  <!--  Plugin for the DateTimePicker, full documentation here: https://eonasdan.github.io/bootstrap-datetimepicker/ -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/bootstrap-datetimepicker.min.js') }}"></script>
  <!--  DataTables.net Plugin, full documentation here: https://datatables.net/  -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/jquery.dataTables.min.js') }}"></script>
  <!--  Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/bootstrap-tagsinput.js') }}"></script>
  <!-- Plugin for Fileupload, full documentation here: http://www.jasny.net/bootstrap/javascript/#fileinput -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/jasny-bootstrap.min.js') }}"></script>
  <!--  Full Calendar Plugin, full documentation here: https://github.com/fullcalendar/fullcalendar    -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/fullcalendar.min.js') }}"></script>
  <!-- Vector Map plugin, full documentation here: http://jvectormap.com/documentation/ -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/jquery-jvectormap.js') }}"></script>
  <!--  Plugin for the Sliders, full documentation here: http://refreshless.com/nouislider/ -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/nouislider.min.js') }}"></script>
  <!-- Include a polyfill for ES6 Promises (optional) for IE11, UC Browser and Android browser support SweetAlert -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/core-js/2.4.1/core.js"></script>
  <!-- Library for adding dinamically elements -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/arrive.min.js') }}"></script>
  <!--  Google Maps Plugin    -->
  <!-- Chartist JS -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/chartist.min.js') }}"></script>
  <!--  Notifications Plugin    -->
  <script src="{{ URL::asset ('Plantilla/assets/js/plugins/bootstrap-notify.js') }}"></script>
  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{ URL::asset ('Plantilla/assets/js/material-dashboard.js?v=2.1.2') }}" type="text/javascript"></script>
  <!-- Material Dashboard DEMO methods, don't include it in your project! -->
  <script src="{{ URL::asset ('Plantilla/assets/demo/demo.js') }}"></script>

  <script>
    $(document).ready(function() {
      // Recalcular la barra de scroll del menu (solo si la plantilla la activo)
      function actualizarScrollMenu() {
        if ($('.sidebar .sidebar-wrapper').hasClass('ps')) {
          $('.sidebar .sidebar-wrapper').perfectScrollbar('update');
        }
      }

      // Si ninguna seccion se abrio por la pagina actual, abrir la ultima que el usuario abrio
      var guardada = sessionStorage.getItem('menuSeccion');
      if ($('.menu-seccion-lista:visible').length == 0 && guardada && $('#' + guardada).length) {
        $('#' + guardada).show();
        $('a[href="#' + guardada + '"]').removeClass('collapsed');
      }

      // Abrir o cerrar una seccion del menu al darle clic a su titulo (tipo acordeon)
      $('.menu-seccion-titulo').off('click').on('click', function(e) {
        e.preventDefault();
        var lista = $(this).next('.menu-seccion-lista');
        // Si todavia se esta moviendo, ignorar el clic (evita que se abra y se cierre solo)
        if (lista.is(':animated')) return;

        if (lista.is(':visible')) {
          // Estaba abierta: se cierra
          $(this).addClass('collapsed');
          lista.slideUp(200, actualizarScrollMenu);
          sessionStorage.removeItem('menuSeccion');
        } else {
          // Cerrar las otras secciones abiertas y abrir esta
          $('.menu-seccion-lista:visible').not(lista).slideUp(200);
          $('.menu-seccion-titulo').not(this).addClass('collapsed');
          $(this).removeClass('collapsed');
          lista.slideDown(200, actualizarScrollMenu);
          sessionStorage.setItem('menuSeccion', lista.attr('id'));
        }
      });

      // Javascript method's body can be found in assets/js/demos.js
      md.initDashboardPageCharts();

    });
  </script>
</body>

</html>
