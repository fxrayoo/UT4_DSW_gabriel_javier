<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;

abstract class Controller
{
    // Ejecuta la llamada al servicio y traduce el resultado (o el fallo) a JSON
    protected function reenviar($llamada)
    {
        try {
            $respuesta = $llamada();
        } catch (ConnectionException $e) {
            // Timeout => 504, servicio caído => 503
            if (str_contains($e->getMessage(), 'timed out')) {
                return response()->json(['mensaje' => 'El servicio de voluntariado ha tardado demasiado'], 504);
            }
            return response()->json(['mensaje' => 'El servicio de voluntariado no está disponible'], 503);
        }

        // Error del servicio o respuesta que no es JSON
        if ($respuesta->serverError() || $respuesta->json() === null) {
            return response()->json(['mensaje' => 'Respuesta no válida del servicio de voluntariado'], 502);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }

    protected function sinToken()
    {
        return response()->json(['mensaje' => 'Falta el token'], 401);
    }
}
