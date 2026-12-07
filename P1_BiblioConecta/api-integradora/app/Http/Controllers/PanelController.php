<?php

namespace App\Http\Controllers;

use App\Services\BibliotecaService;
use App\Services\AgendaService;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;

class PanelController extends Controller
{
    public function panel(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['mensaje' => 'Falta el token'], 401);
        }

        $biblioteca = new BibliotecaService();
        $agenda = new AgendaService();

        try {
            $perfil = $biblioteca->perfil($token);
            $reservas = $biblioteca->reservas($token);
        } catch (ConnectionException $e) {
            return response()->json(['mensaje' => 'La biblioteca no esta disponible'], 503);
        }

        if ($perfil->status() == 401) {
            return response()->json(['mensaje' => 'Token no valido'], 401);
        }

        if (!$perfil->successful() || !$reservas->successful()) {
            return response()->json(['mensaje' => 'Error al consultar la biblioteca'], 502);
        }

        $actividades = [];
        $advertencias = [];
        $estadoAgenda = 'ok';

        try {
            $respuestaAgenda = $agenda->actividades(null);

            if ($respuestaAgenda->successful()) {
                $actividades = $respuestaAgenda->json();
            } else {
                $estadoAgenda = 'error';
                $advertencias[] = 'Error';
            }
        } catch (ConnectionException $e) {
            $estadoAgenda = 'no disponible';
            $advertencias[] = 'no disponible';
        }

        return response()->json([
            'usuario' => $perfil->json(),
            'reservas' => $reservas->json(),
            'actividades' => $actividades,
            'estado_fuentes' => [
                'biblioteca' => 'ok',
                'agenda' => $estadoAgenda,
            ],
            'advertencias' => $advertencias,
        ]);
    }
}