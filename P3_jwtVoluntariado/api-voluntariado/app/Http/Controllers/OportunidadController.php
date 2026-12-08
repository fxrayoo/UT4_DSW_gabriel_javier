<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use Illuminate\Http\Request;

class OportunidadController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha' => 'nullable|date',
            'estado' => 'nullable|string',
        ]);

        $consulta = Oportunidad::query();

        if ($request->filled('fecha')) {
            $consulta->whereDate('fecha', $request->fecha);
        }
        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }

        return response()->json($consulta->orderBy('fecha')->get());
    }

    public function show($id)
    {
        $oportunidad = Oportunidad::find($id);

        if (!$oportunidad) {
            return response()->json(['mensaje' => 'Oportunidad no encontrada'], 404);
        }

        return response()->json($oportunidad);
    }

    public function store(Request $request)
    {
        // El rol sale del usuario del token, nunca del cuerpo
        if ($request->user()->rol !== 'gestor') {
            return response()->json(['mensaje' => 'Solo un gestor puede crear oportunidades'], 403);
        }

        $datos = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha' => 'required|date',
            'lugar' => 'required|string|max:255',
            'plazas_disponibles' => 'required|integer|min:0',
        ]);

        $datos['estado'] = $datos['plazas_disponibles'] > 0 ? 'abierta' : 'completa';

        return response()->json(Oportunidad::create($datos), 201);
    }
}
