<?php

namespace App\Http\Controllers;

use App\Services\GatewayService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;

class IncidenciaController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'ruta_id' => 'required|integer',
            'descripcion' => 'required|string',
            'estado' => 'nullable|in:activa,resuelta',
            'fecha' => 'nullable|date',
        ]);

        $datos['estado'] = $datos['estado'] ?? 'activa';
        $datos['fecha'] = $datos['fecha'] ?? now()->toDateString();

        $gateway = new GatewayService();

        try {
            // Antes de crear se comprueba que la ruta existe
            $ruta = $gateway->ruta($datos['ruta_id']);

            if ($ruta->status() == 404) {
                return response()->json(['mensaje' => 'La ruta no existe', 'errors' => ['ruta_id' => ['La ruta no existe']]], 422);
            }
            if (!$ruta->successful()) {
                return response()->json(['mensaje' => 'Error al comprobar la ruta'], 502);
            }

            $respuesta = $gateway->crearIncidencia($datos);
        } catch (ConnectionException $e) {
            return $this->errorGateway($e);
        }

        if ($respuesta->json() === null || $respuesta->serverError()) {
            return response()->json(['mensaje' => 'Respuesta no válida de la Gateway'], 502);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'estado' => 'nullable|in:activa,resuelta',
            'descripcion' => 'nullable|string',
        ]);

        $gateway = new GatewayService();

        try {
            $respuesta = $gateway->actualizarIncidencia($id, $datos);
        } catch (ConnectionException $e) {
            return $this->errorGateway($e);
        }

        if ($respuesta->json() === null || $respuesta->serverError()) {
            return response()->json(['mensaje' => 'Respuesta no válida de la Gateway'], 502);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }
}
