@extends('plantilla')

@section('contenido')
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Exo&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>
    body{
      font-family: 'Exo', sans-serif;
    }
    .header-col{
      background: #E3E9E5;
      color:#536170;
      text-align: center;
      font-size: 20px;
      font-weight: bold;
    }
    .header-calendar{
      background: #EE192D;color:white;
    }
    .box-day{
      border:1px solid #E3E9E5;
      height:150px;
    }
    .box-dayoff{
      border:1px solid #E3E9E5;
      height:150px;
      background-color: #ccd1ce;
    }
    .container{
      margin-right:150px;
    }
    </style>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-11">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title ">Alta Consultas</h4>
        </div>
        <br>
        <div class="formulario">
    
          @if (count($errors) > 0)
            <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <ul>
              @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
            </div>
          @endif
          @if ($message = Session::get('success'))
          <div class="alert alert-success alert-block">
            <button type="button" class="close" data-dismiss="alert">×</button>
              <strong>{{ $message }}</strong>
          </div>
          @endif


          <div class="col-md-8">
            <form action="{{ asset('/Evento/create/') }}" method="post">
              @csrf
              <div class="fomr-group">
                <label>Titulo de la consulta:</label>
                <input type="text" class="form-control" name="titulo">
              </div>
              <div class="fomr-group">
                <label>Descripcion de la consulta:</label>
                <input type="text" class="form-control" name="descripcion">
              </div>
              <div class="fomr-group">
                <label>Fecha que se realizara la consulta?</label>
                <input type="date" class="form-control" name="fecha">
              </div>
              <br>
              
              <div class="fomr-group">
                <label>Hora de consulta</label>
                <input type="time" class="form-control" name="hora">
              </div><br>
              <div class="fomr-group">
                <label>Fecha de fin (opcional)</label>
                <input type="date" class="form-control" name="fecha_fin">
              </div>
              <div class="fomr-group">
                <label>Hora de fin (opcional)</label>
                <input type="time" class="form-control" name="hora_fin">
              </div><br>
              <div class="fomr-group">
                <label>Médico (opcional)</label>
                <select class="form-control" name="id_medico">
                  <option value="">Sin médico</option>
                  @foreach($medicos as $medico)
                    <option value="{{$medico->id}}">{{$medico->nombre}} {{$medico->apellido_paterno}} {{$medico->apellido_materno}}</option>
                  @endforeach
                </select>
              </div><br>
              <input type="submit" class="btn btn-success" value="Guardar">
              <a class="btn btn-info"  href="{{ asset('/Evento/index') }}">Atras</a>
            </form>
          </div>
    </div>
        <div>
        </div>
        <div>

  <style>
    .formulario{
      margin-left: 40px;
    }
  </style>
@stop