<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use Illuminate\Http\Request;

class ActividadController extends Controller
{
    public function index(Request $request)
    {
        $actividades = Actividad::query();

        if ($request->has('fecha')) {
            $actividades->where('fecha', $request->fecha);
        }

        return response()->json($actividades->get());
    }

    public function show($id)
    {
        $actividad = Actividad::find($id);

        if (!$actividad) {
            return response()->json(['mensaje' => 'NO se ha encontrado la actividad'], 404);
        }

        return response()->json($actividad);
    }
}