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
    protected $fillable = ['id', 'id_consulta', 'fecha', 'indicaciones', 'costo_consulta', 'costo_adicional', 'total', 'created_at', 'updated_at', 'deleted_at'];
}
