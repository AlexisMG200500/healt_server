{{-- Mensajes que mandan los controladores con Session::flash --}}
@if(Session::has('mensaje'))
<div class="alert alert-success">{{Session::get('mensaje')}}</div>
@endif

@if(Session::has('notifi'))
<div class="alert alert-warning">{{Session::get('notifi')}}</div>
@endif

{{-- Modificar --}}
@if(Session::has('mensajemodifica'))
<div class="alert alert-info">{{Session::get('mensajemodifica')}}</div>
@endif

{{-- Desactivar --}}
@if(Session::has('mensajedesactiva'))
<div class="alert alert-warning">{{Session::get('mensajedesactiva')}}</div>
@endif

{{-- Error o borrar --}}
@if(Session::has('mensajeerror'))
<div class="alert alert-danger">{{Session::get('mensajeerror')}}</div>
@endif

@if(Session::has('mensajeborrar'))
<div class="alert alert-danger">{{Session::get('mensajeborrar')}}</div>
@endif

@if(Session::has('mensaje2'))
<div class="alert alert-danger">{{Session::get('mensaje2')}}</div>
@endif
