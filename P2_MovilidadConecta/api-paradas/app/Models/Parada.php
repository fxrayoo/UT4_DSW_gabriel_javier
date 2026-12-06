<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parada extends Model
{
    protected $fillable = ['nombre', 'zona', 'accesible', 'rutas_asociadas'];

    protected $casts = [
        'accesible' => 'boolean',
        'rutas_asociadas' => 'array',
    ];
}
