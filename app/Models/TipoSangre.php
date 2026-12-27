<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoSangre extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tipos_sangre';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'tipo', 'created_at', 'updated_at', 'deleted_at'];
}
