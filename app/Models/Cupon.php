<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cupon extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cupones';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'codigo', 'porcentaje', 'descripcion', 'fecha_vencimiento', 'id_usuario', 'usado', 'id_consulta', 'created_at', 'updated_at', 'deleted_at'];
}
