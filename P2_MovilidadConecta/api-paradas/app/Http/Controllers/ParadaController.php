<?php

namespace App\Http\Controllers;

use App\Models\Parada;
use Illuminate\Http\Request;

class ParadaController extends Controller
{
    public function index(Request $request)
    {
        $paradas = Parada::query();

        if ($request->has('zona')) {
            $paradas->where('zona', $request->zona);
        }

        $paradas = $paradas->get();

        if ($request->has('ruta_id')) {
            $paradas = $paradas->filter(function ($parada) use ($request) {
                return in_array($request->ruta_id, $parada->rutas_asociadas);
            })->values();
        }

        return response()->json($paradas);
    }

    public function show($id)
    {
        $parada = Parada::find($id);

        if (!$parada) {
            return response()->json(['mensaje' => 'Parada no encontrada'], 404);
        }

        return response()->json($parada);
    }
}