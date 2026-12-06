<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incidencia extends Model
{
    protected $fillable = ['ruta_id', 'descripcion', 'estado', 'fecha'];
}
