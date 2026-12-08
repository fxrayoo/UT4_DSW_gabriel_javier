<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oportunidad extends Model
{
    protected $table = 'oportunidades';

    protected $fillable = ['titulo', 'descripcion', 'fecha', 'lugar', 'plazas_disponibles', 'estado'];
}
