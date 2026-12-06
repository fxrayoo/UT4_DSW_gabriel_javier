<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    protected $fillable = ['nombre', 'origen', 'destino', 'zona', 'accesible'];

    protected $casts = [
        'accesible' => 'boolean',
    ];
}