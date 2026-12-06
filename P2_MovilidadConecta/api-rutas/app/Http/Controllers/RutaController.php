<?php

namespace App\Http\Controllers;

use App\Models\Ruta;
use Illuminate\Http\Request;

class RutaController extends Controller
{
    public function index(Request $request)
    {
        $rutas = Ruta::query();

        if ($request->has('zona')) {
            $rutas->where('zona', $request->zona);
        }

        return response()->json($rutas->get());
    }

    public function show($id)
    {
        $ruta = Ruta::find($id);

        if (!$ruta) {
            return response()->json(['mensaje' => 'Ruta no encontrada'], 404);
        }

        return response()->json($ruta);
    }
}