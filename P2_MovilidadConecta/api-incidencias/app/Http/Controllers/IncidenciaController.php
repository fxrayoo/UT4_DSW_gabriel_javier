<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incidencia;

class IncidenciaController extends Controller
{
    public function index(Request $request) {
        $incidencias = Incidencia::query();

        if ($request->has('estado')) {
            $incidencias->where('estado', $request->estado);
        }

        if ($request->has('ruta_id')) {
            $incidencias->where('ruta_id', $request->ruta_id);
        }

        return response()->json($incidencias->get());

    }

    public function show($id) {
        $incidencia = Incidencia::find($id);

        if (!$incidencia) {
            return response()->json(['mensaje' => 'No se ha encontrado ninguna incidencia'], 404);
        }

        return response()->json($incidencia);

    }

    public function store(Request $request) {
        $datos = $request->validate([
            'ruta_id' => 'required|integer|min:1',
            'descripcion' => 'required|string|max:300',
            'estado' => 'required|in:activa,resuelta',
            'fecha' => 'required|date',
        ]);

        $incidencia = Incidencia::create($datos);

        return response()->json($incidencia, 201);
    }

    public function update(Request $request, $id) {
        $incidencia = Incidencia::find($id);

        if (!$incidencia) {
            return response()->json(['mensaje' => 'No se ha encontraddo ninguna incidencia'], 404);
        }

        $datos = $request->validate([
            'descripcion' => 'sometimes|string|max:300',
            'estado' => 'sometimes|in:activa,resuelta',
        ]);

        $incidencia->update($datos);

        return response()->json($incidencia);
    }
}
