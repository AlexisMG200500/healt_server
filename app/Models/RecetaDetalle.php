<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecetaDetalle extends Model
{
    use HasFactory;

    protected $table = 'receta_detalles';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'id_receta', 'id_medicamento', 'cantidad', 'dosis', 'periodo', 'precio', 'created_at', 'updated_at'];
}
