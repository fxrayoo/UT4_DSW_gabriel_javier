<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GatewayService
{
    // Mismo identificador en todas las llamadas de una petición
    public $correlacion;

    public function __construct()
    {
        $this->correlacion = (string) Str::uuid();
    }

    private function cliente()
    {
        return Http::acceptJson()
            ->timeout(config('services.gateway.timeout'))
            ->withHeaders(['X-Correlation-ID' => $this->correlacion]);
    }

    private function url($ruta)
    {
        return config('services.gateway.url') . $ruta;
    }

    private function log($metodo, $ruta, $inicio, $estado)
    {
        Log::info('integradora', [
            'correlacion' => $this->correlacion,
            'metodo' => $metodo,
            'ruta' => $ruta,
            'duracion_ms' => round((microtime(true) - $inicio) * 1000),
            'estado' => $estado,
        ]);
    }

    // Llamada simple. Si la Gateway no responde lanza ConnectionException
    private function llamar($metodo, $ruta, $datos = [])
    {
        $inicio = microtime(true);

        try {
            if ($metodo === 'GET') {
                $respuesta = $this->cliente()->get($this->url($ruta), $datos);
            } else {
                $respuesta = $this->cliente()->send($metodo, $this->url($ruta), ['json' => $datos]);
            }
        } catch (ConnectionException $e) {
            $this->log($metodo, $ruta, $inicio, 'error de conexión');
            throw $e;
        }

        $this->log($metodo, $ruta, $inicio, $respuesta->status());

        return $respuesta;
    }

    public function rutas($zona = null)
    {
        return $this->llamar('GET', '/rutas', ['zona' => $zona]);
    }

    public function ruta($id)
    {
        return $this->llamar('GET', '/rutas/' . $id);
    }

    public function paradas($filtros)
    {
        return $this->llamar('GET', '/paradas', $filtros);
    }

    public function incidencias($filtros)
    {
        return $this->llamar('GET', '/incidencias', $filtros);
    }

    public function crearIncidencia($datos)
    {
        return $this->llamar('POST', '/incidencias', $datos);
    }

    public function actualizarIncidencia($id, $datos)
    {
        return $this->llamar('PATCH', '/incidencias/' . $id, $datos);
    }

    // Las tres fuentes de la ruta, una detrás de otra
    // Cada valor es una respuesta o la excepción si falló la conexión
    public function detalleSecuencial($id)
    {
        $resultado = [];

        $llamadas = [
            'ruta' => fn () => $this->ruta($id),
            'paradas' => fn () => $this->paradas(['ruta_id' => $id]),
            'incidencias' => fn () => $this->incidencias(['ruta_id' => $id]),
        ];

        foreach ($llamadas as $nombre => $llamada) {
            try {
                $resultado[$nombre] = $llamada();
            } catch (ConnectionException $e) {
                $resultado[$nombre] = $e;
            }
        }

        return $resultado;
    }

    // Las tres fuentes a la vez con Http::pool()
    public function detalleConcurrente($id)
    {
        $inicio = microtime(true);
        $base = config('services.gateway.url');

        $respuestas = Http::pool(fn ($pool) => [
            $pool->as('ruta')->acceptJson()->timeout(config('services.gateway.timeout'))
                ->withHeaders(['X-Correlation-ID' => $this->correlacion])->get($base . '/rutas/' . $id),
            $pool->as('paradas')->acceptJson()->timeout(config('services.gateway.timeout'))
                ->withHeaders(['X-Correlation-ID' => $this->correlacion])->get($base . '/paradas', ['ruta_id' => $id]),
            $pool->as('incidencias')->acceptJson()->timeout(config('services.gateway.timeout'))
                ->withHeaders(['X-Correlation-ID' => $this->correlacion])->get($base . '/incidencias', ['ruta_id' => $id]),
        ]);

        $this->log('GET', '/rutas/' . $id . ' (pool)', $inicio, 'pool');

        return $respuestas;
    }
}
