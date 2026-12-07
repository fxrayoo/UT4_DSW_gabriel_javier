<?php

namespace App\Http\Controllers;

use App\Services\BibliotecaService;
use App\Services\AgendaService;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;

class CatalogoController extends Controller
{
    public function catalogo(Request $request)
    {
        $biblioteca = new BibliotecaService();

        try {
            $respuesta = $biblioteca->libros($request->categoria);
        } catch (ConnectionException $e) {
            return response()->json(['mensaje' => 'La biblioteca no esta disponible'], 503);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }

    public function agenda(Request $request)
    {
        $agenda = new AgendaService();

        try {
            $respuesta = $agenda->actividades($request->fecha);
        } catch (ConnectionException $e) {
            return response()->json(['mensaje' => 'La agenda no esta disponible'], 503);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }

    public function actividad($id)
    {
        $agenda = new AgendaService();

        try {
            $respuesta = $agenda->actividad($id);
        } catch (ConnectionException $e) {
            return response()->json(['mensaje' => 'La agenda no esta disponible'], 503);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }
}