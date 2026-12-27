<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EncuestaCovid extends Model
{
    use HasFactory;

    protected $table = 'encuestas_covid';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'id_usuario', 'fecha', 'resultado', 'created_at', 'updated_at'];
}
