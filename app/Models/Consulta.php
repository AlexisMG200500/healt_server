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
    protected $fillable = ['id', 'id_paciente', 'id_medico', 'id_status', 'fecha', 'motivo', 'peso', 'talla', 'temperatura', 'presion', 'diagnostico', 'observaciones', 'created_at', 'updated_at', 'deleted_at'];
}
