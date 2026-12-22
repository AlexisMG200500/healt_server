<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consulta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'consultas';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'id_medico', 'id_especialidad', 'fecha', 'peso', 'observaciones', 'id_status', 'paciente', 'remember_token', 'created_at', 'updated_at', 'deleted_at'];
}
