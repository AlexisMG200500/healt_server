<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Municipio extends Model
{
    protected $table = 'municipios';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'municipio', 'created_at', 'updated_at', 'deleted_at'];
}
