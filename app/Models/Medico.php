<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medico extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'medicos';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'nombre', 'apellido_paterno', 'apellido_materno', 'localidad', 'sexo', 'edad', 'telefono', 'email', 'calle', 'numero_exterior', 'numero_interior', 'colonia', 'id_municipio', 'id_usuario', 'id_especialidad', 'cedula', 'hora_entrada', 'hora_salida', 'precio_consulta', 'foto', 'tipo', 'direccion_clinica', 'latitud', 'longitud', 'remember_token', 'created_at', 'updated_at', 'deleted_at'];
}
