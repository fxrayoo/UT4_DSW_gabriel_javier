<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Oportunidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscripcionController extends Controller
{
    // Solo las inscripciones del usuario del token
    public function index(Request $request)
    {
        $inscripciones = Inscripcion::with('oportunidad')
            ->where('usuario_id', $request->user()->id)
            ->get();

        return response()->json($inscripciones);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'oportunidad_id' => 'required|integer',
        ]);

        $usuario = $request->user();

        // Transacción para que plazas e inscripción cambien a la vez
        return DB::transaction(function () use ($datos, $usuario) {
            $oportunidad = Oportunidad::lockForUpdate()->find($datos['oportunidad_id']);

            if (!$oportunidad) {
                return response()->json(['mensaje' => 'Oportunidad no encontrada'], 404);
            }

            $duplicada = Inscripcion::where('usuario_id', $usuario->id)
                ->where('oportunidad_id', $oportunidad->id)
                ->where('estado', 'activa')
                ->exists();

            if ($duplicada) {
                return response()->json(['mensaje' => 'Ya estás inscrito en esta oportunidad'], 409);
            }

            if ($oportunidad->plazas_disponibles < 1) {
                return response()->json(['mensaje' => 'No quedan plazas'], 409);
            }

            $inscripcion = Inscripcion::create([
                'usuario_id' => $usuario->id,
                'oportunidad_id' => $oportunidad->id,
                'fecha' => now()->toDateString(),
                'estado' => 'activa',
            ]);

            $oportunidad->plazas_disponibles -= 1;
            if ($oportunidad->plazas_disponibles == 0) {
                $oportunidad->estado = 'completa';
            }
            $oportunidad->save();

            return response()->json($inscripcion, 201);
        });
    }

    public function cancelar(Request $request, $id)
    {
        $usuario = $request->user();

        return DB::transaction(function () use ($id, $usuario) {
            $inscripcion = Inscripcion::lockForUpdate()->find($id);

            // Una inscripción ajena se trata como si no existiera
            if (!$inscripcion || $inscripcion->usuario_id !== $usuario->id) {
                return response()->json(['mensaje' => 'Inscripción no encontrada'], 404);
            }

            if ($inscripcion->estado === 'cancelada') {
                return response()->json(['mensaje' => 'La inscripción ya estaba cancelada'], 409);
            }

            $inscripcion->estado = 'cancelada';
            $inscripcion->save();

            // Se devuelve la plaza una sola vez
            $oportunidad = Oportunidad::lockForUpdate()->find($inscripcion->oportunidad_id);
            $oportunidad->plazas_disponibles += 1;
            if ($oportunidad->estado === 'completa') {
                $oportunidad->estado = 'abierta';
            }
            $oportunidad->save();

            return response()->json($inscripcion);
        });
    }
}
