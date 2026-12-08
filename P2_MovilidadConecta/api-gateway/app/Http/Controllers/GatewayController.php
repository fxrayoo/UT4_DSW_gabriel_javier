<?php

namespace App\Http\Controllers;

use App\Services\GatewayService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GatewayController extends Controller
{
    public function reenviar(Request $request, $servicio, $id = null)
    {
        $correlacion = $request->attributes->get('correlacion');
        $metodo = $request->method();
        $destino = config('gateway.destinos.' . $servicio);

        // Recurso no registrado
        if (!$destino) {
            return response()->json(['mensaje' => 'Recurso no encontrado'], 404);
        }

        // Método no permitido (POST sin id y PATCH con id)
        $permitido = in_array($metodo, $destino['metodos'])
            && !($metodo === 'POST' && $id !== null)
            && !($metodo === 'PATCH' && $id === null);

        if (!$permitido) {
            return response()->json(['mensaje' => 'Método no permitido'], 405)
                ->header('Allow', implode(', ', $destino['metodos']));
        }

        $inicio = microtime(true);
        $ruta = '/' . $servicio . ($id !== null ? '/' . $id : '');
        $filtros = $request->query();
        $cuerpo = $request->json()->all();

        try {
            $respuesta = (new GatewayService())->llamar($servicio, $metodo, $id, $filtros, $cuerpo, $correlacion);
        } catch (ConnectionException $e) {
            $timeout = str_contains($e->getMessage(), 'timed out');
            $this->registrar($correlacion, $servicio, $metodo, $ruta, $inicio, $timeout ? 504 : 503, $timeout ? 'timeout' : 'conexion');

            return response()->json(
                ['mensaje' => $timeout ? 'El servicio ha tardado demasiado' : 'Servicio no disponible'],
                $timeout ? 504 : 503
            );
        }

        $estado = $respuesta->status();

        // Solo se trasladan los estados esperados y con JSON válido
        if (!in_array($estado, [200, 201, 404, 422]) || $respuesta->json() === null) {
            $this->registrar($correlacion, $servicio, $metodo, $ruta, $inicio, 502, 'respuesta inesperada del destino (' . $estado . ')');

            return response()->json(['mensaje' => 'Respuesta no válida del servicio'], 502);
        }

        $this->registrar($correlacion, $servicio, $metodo, $ruta, $inicio, $estado, null);

        return response()->json($respuesta->json(), $estado);
    }

    public function health()
    {
        return response()->json(['estado' => 'ok', 'servicio' => 'gateway']);
    }

    public function estadoServicios()
    {
        $servicio = new GatewayService();
        $resultado = [];
        $todosOk = true;

        foreach (array_keys(config('gateway.destinos')) as $nombre) {
            $resultado[$nombre] = $servicio->comprobar($nombre);
            if ($resultado[$nombre]['estado'] !== 'ok') {
                $todosOk = false;
            }
        }

        return response()->json([
            'estado_general' => $todosOk ? 'ok' : 'degradado',
            'servicios' => $resultado,
        ], $todosOk ? 200 : 503);
    }

    // Una línea de log por petición (sin cuerpos ni cabeceras)
    private function registrar($correlacion, $servicio, $metodo, $ruta, $inicio, $estado, $error)
    {
        Log::info('gateway', [
            'correlacion' => $correlacion,
            'destino' => $servicio,
            'metodo' => $metodo,
            'ruta' => $ruta,
            'duracion_ms' => round((microtime(true) - $inicio) * 1000),
            'estado' => $estado,
            'error' => $error,
        ]);
    }
}
