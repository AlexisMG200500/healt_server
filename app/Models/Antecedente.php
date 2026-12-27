<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Antecedente extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'antecedentes';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'id_paciente', 'tipo', 'descripcion', 'created_at', 'updated_at', 'deleted_at'];
}
