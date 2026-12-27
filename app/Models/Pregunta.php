<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pregunta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'preguntas';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'pregunta', 'orden', 'created_at', 'updated_at', 'deleted_at'];
}
