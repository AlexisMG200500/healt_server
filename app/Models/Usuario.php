<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Usuario extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'nombre', 'apellido_paterno', 'apellido_materno', 'sexo', 'fecha_nacimiento', 'telefono', 'id_tipo_sangre', 'email', 'password', 'tipo_usuario', 'id_municipio', 'direccion', 'latitud', 'longitud', 'created_at', 'updated_at', 'deleted_at'];
}
