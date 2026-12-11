<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Especialidad extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'especialidades';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'especialidad', 'remember_token', 'created_at', 'updated_at', 'deleted_at'];
}
