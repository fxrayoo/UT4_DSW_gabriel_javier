<?php

namespace App\Http\Controllers;

use App\Services\GatewayService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;

class MovilidadController extends Controller
{
    // Rutas y paradas de una zona, con las incidencias de cada ruta
    public function movilidad(Request $request)
    {
        $zona = $request->query('zona');
        $gateway = new GatewayService();
        $advertencias = [];
        $estado = ['rutas' => 'ok', 'paradas' => 'ok', 'incidencias' => 'ok'];

        // Rutas es la fuente principal: sin ella no hay respuesta
        try {
            $rutas = $gateway->rutas($zona);
        } catch (ConnectionException $e) {
            return $this->errorGateway($e);
        }

        if (!$rutas->successful()) {
            return response()->json(['mensaje' => 'Error al consultar las rutas'], 502);
        }

        $paradas = [];
        $incidencias = [];

        try {
            $respuesta = $gateway->paradas(['zona' => $zona]);
            if ($respuesta->successful()) {
                $paradas = $this->lista($respuesta->json());
            } else {
                $estado['paradas'] = 'error';
                $advertencias[] = 'No se han podido obtener las paradas';
            }
        } catch (ConnectionException $e) {
            $estado['paradas'] = 'no disponible';
            $advertencias[] = 'Paradas no disponible';
        }

        try {
            $respuesta = $gateway->incidencias([]);
            if ($respuesta->successful()) {
                $incidencias = $this->lista($respuesta->json());
            } else {
                $estado['incidencias'] = 'error';
                $advertencias[] = 'No se han podido obtener las incidencias';
            }
        } catch (ConnectionException $e) {
            $estado['incidencias'] = 'no disponible';
            $advertencias[] = 'Incidencias no disponible';
        }

        // Se relacionan por ruta_id
        $listaRutas = [];
        foreach ($this->lista($rutas->json()) as $ruta) {
            $ruta['incidencias'] = array_values(array_filter($incidencias, fn ($i) => ($i['ruta_id'] ?? null) == $ruta['id']));
            $listaRutas[] = $ruta;
        }

        return response()->json([
            'zona' => $zona,
            'resumen' => [
                'rutas' => count($listaRutas),
                'paradas' => count($paradas),
                'incidencias' => count($incidencias),
            ],
            'rutas' => $listaRutas,
            'paradas' => $paradas,
            'estado_fuentes' => $estado,
            'advertencias' => $advertencias,
        ]);
    }

    // Ruta + paradas + incidencias. ?modo=pool usa Http::pool()
    public function detalle(Request $request, $id)
    {
        $gateway = new GatewayService();
        $modo = $request->query('modo') === 'pool' ? 'pool' : 'secuencial';
        $inicio = microtime(true);

        $fuentes = $modo === 'pool' ? $gateway->detalleConcurrente($id) : $gateway->detalleSecuencial($id);

        $duracion = round((microtime(true) - $inicio) * 1000);

        $ruta = $fuentes['ruta'];

        // Sin ruta principal no hay detalle
        if ($ruta instanceof \Throwable) {
            return $this->errorGateway($ruta);
        }
        if ($ruta->status() == 404) {
            return response()->json(['mensaje' => 'Ruta no encontrada'], 404);
        }
        if (!$ruta->successful()) {
            return response()->json(['mensaje' => 'Error al consultar la ruta'], 502);
        }

        $paradas = [];
        $incidencias = [];
        $estado = ['ruta' => 'ok', 'paradas' => 'ok', 'incidencias' => 'ok'];
        $advertencias = [];

        foreach (['paradas', 'incidencias'] as $nombre) {
            $fuente = $fuentes[$nombre];

            if ($fuente instanceof \Throwable) {
                $estado[$nombre] = 'no disponible';
                $advertencias[] = ucfirst($nombre) . ' no disponible: información parcial';
            } elseif (!$fuente->successful()) {
                $estado[$nombre] = 'error';
                $advertencias[] = 'Error al consultar ' . $nombre . ': información parcial';
            } elseif ($nombre === 'paradas') {
                $paradas = $this->lista($fuente->json());
            } else {
                $incidencias = $this->lista($fuente->json());
            }
        }

        return response()->json([
            'ruta' => $ruta->json(),
            'paradas' => $paradas,
            'incidencias' => $incidencias,
            'resumen' => [
                'paradas' => count($paradas),
                'incidencias' => count($incidencias),
            ],
            'estado_fuentes' => $estado,
            'advertencias' => $advertencias,
            'modo' => $modo,
            'duracion_ms' => $duracion,
        ]);
    }

    public function incidenciasActivas()
    {
        $gateway = new GatewayService();

        try {
            $respuesta = $gateway->incidencias(['estado' => 'activa']);
        } catch (ConnectionException $e) {
            return $this->errorGateway($e);
        }

        if (!$respuesta->successful() || $respuesta->json() === null) {
            return response()->json(['mensaje' => 'Error al consultar las incidencias'], 502);
        }

        return response()->json($this->lista($respuesta->json()));
    }
}
