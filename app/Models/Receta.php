<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'recetas';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'fecha', 'id_paciente', 'id_medico', 'tipo_medicamento', 'medicamento', 'informacion', 'dosis', 'periodo', 'observacion', 'preciocon', 'costoadicional', 'preciomed', 'totalpagar', 'created_at', 'updated_at', 'deleted_at'];
}
