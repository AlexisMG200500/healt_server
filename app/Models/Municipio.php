<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Municipio extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'municipios';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'municipio', 'created_at', 'updated_at', 'deleted_at'];
}
