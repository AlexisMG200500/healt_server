<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paciente extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pacientes';
    protected $primaryKey = 'id';
    protected $fillable = ['nombre', 'apellido_paterno', 'apellido_materno', 'sexo', 'edad', 'tipo_sangre', 'telefono', 'email'];
}
