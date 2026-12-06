<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = ['usuario_id', 'libro_id', 'fecha', 'estado'];

    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }
}