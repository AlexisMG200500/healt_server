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
    protected $fillable = ['id', 'direccion', 'numero_interior', 'id_municipio', 'id_usuario', 'id_especialidad', 'cedula', 'precio_consulta', 'foto', 'latitud', 'longitud', 'remember_token', 'created_at', 'updated_at', 'deleted_at'];
}
