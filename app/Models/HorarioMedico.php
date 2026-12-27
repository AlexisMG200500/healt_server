<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HorarioMedico extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'horarios_medico';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'id_medico', 'dia_semana', 'hora_inicio', 'hora_fin', 'created_at', 'updated_at', 'deleted_at'];
}
