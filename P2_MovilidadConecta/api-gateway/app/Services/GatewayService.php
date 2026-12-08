<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GatewayService
{
    // Llamada real al backend registrado. No se siguen redirecciones
    public function llamar($servicio, $metodo, $id, $filtros, $cuerpo, $correlacion)
    {
        $destino = config('gateway.destinos.' . $servicio);

        $url = $destino['url'] . '/' . $destino['recurso'];
        if ($id !== null) {
            $url .= '/' . $id;
        }

        $cliente = Http::acceptJson()
            ->timeout($destino['timeout'])
            ->withoutRedirecting()
            ->withHeaders(['X-Correlation-ID' => $correlacion]);

        if ($metodo === 'GET') {
            return $cliente->get($url, $filtros);
        }

        // POST y PATCH llevan el cuerpo JSON tal cual
        return $cliente->asJson()->send($metodo, $url, ['json' => $cuerpo]);
    }

    // Comprueba de verdad un backend (lista de su recurso)
    public function comprobar($servicio)
    {
        $destino = config('gateway.destinos.' . $servicio);
        $inicio = microtime(true);

        try {
            $respuesta = Http::acceptJson()->timeout(2)->withoutRedirecting()
                ->get($destino['url'] . '/' . $destino['recurso']);
            $estado = $respuesta->successful() ? 'ok' : 'error';
            $codigo = $respuesta->status();
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $estado = 'caido';
            $codigo = null;
        }

        return [
            'estado' => $estado,
            'codigo' => $codigo,
            'duracion_ms' => round((microtime(true) - $inicio) * 1000),
        ];
    }
}
