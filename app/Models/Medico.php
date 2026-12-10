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
    protected $fillable = ['nombre', 'apellido_paterno', 'apellido_materno', 'sexo', 'edad', 'telefono', 'email', 'password', 'calle', 'numero_exterior', 'numero_interior', 'id_municipio', 'colonia', 'id_especialidad', 'hora_entrada', 'hora_salida','foto'];

    protected $hidden = ['password', 'remember_token'];
}
