<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Error cuando la Gateway no contesta (no hay acceso directo alternativo)
    protected function errorGateway($excepcion)
    {
        if (str_contains($excepcion->getMessage(), 'timed out')) {
            return response()->json(['mensaje' => 'La Gateway ha tardado demasiado'], 504);
        }

        return response()->json(['mensaje' => 'La Gateway no está disponible'], 503);
    }

    // Algunas APIs devuelven la lista suelta y otras dentro de "data"
    protected function lista($json)
    {
        if (is_array($json) && isset($json['data']) && is_array($json['data'])) {
            return $json['data'];
        }

        return is_array($json) ? $json : [];
    }
}
