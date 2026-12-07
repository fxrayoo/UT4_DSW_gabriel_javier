<?php

namespace App\Http\Controllers;

use App\Services\BibliotecaService;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;

class ReservaController extends Controller
{
    public function store(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['mensaje' => 'Falta el token'], 401);
        }

        $biblioteca = new BibliotecaService();

        try {
            $respuesta = $biblioteca->crearReserva($token, $request->libro_id);
        } catch (ConnectionException $e) {
            return response()->json(['mensaje' => 'No disponible'], 503);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }

    public function cancelar(Request $request, $id)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['mensaje' => 'Falta el token'], 401);
        }

        $biblioteca = new BibliotecaService();

        try {
            $respuesta = $biblioteca->cancelarReserva($token, $id);
        } catch (ConnectionException $e) {
            return response()->json(['mensaje' => 'No disponible'], 503);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }
}