<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pago extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pagos';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'id_receta', 'id_cupon', 'monto', 'descuento', 'total', 'metodo', 'fecha', 'created_at', 'updated_at', 'deleted_at'];
}
