<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;

    protected $table = 'eventos';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'id_medico', 'titulo', 'descripcion', 'fecha_inicio', 'fecha_fin', 'created_at', 'updated_at'];
}
