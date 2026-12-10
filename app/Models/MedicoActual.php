<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicoActual extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'medicos_actuales';
    protected $primaryKey = 'id';
    protected $fillable = ['nombre', 'appaterno', 'apmaterno', 'localidad', 'telefono', 'sexo', 'id_especialidad', 'cedula', 'horainicio', 'horafin', 'foto', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];
}
