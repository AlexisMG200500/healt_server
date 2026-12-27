<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicamento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'medicamentos';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'nombre', 'presentacion', 'precio', 'created_at', 'updated_at', 'deleted_at'];
}
