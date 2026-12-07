<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Libro;
use App\Models\Reserva;


class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $reservas = Reserva::with('libro')
            ->where('usuario_id', $request->user()->id)
            ->get();

        return response()->json($reservas);
    }

    public function store(Request $request) {
        $request->validate([
            'libro_id' => 'required|integer',
        ]);

        $libro = Libro::find($request->libro_id);

        if (!$libro) {
            return response()->json(['mensaje' => 'Libro no encontrado'], 404);
        }

        if ($libro->ejemplares_disponibles <= 0) {
            return response()->json(['mensaje' => 'El libro esta agotado'], 409);
        }

        $yaReservado = Reserva::where('usuario_id', $request->user()->id)->where('libro_id', $libro->id)->where('estado', 'activa')->exists();

        if ($yaReservado) {
            return response()->json(['mensaje' => 'Ya lo tiene en reserva'], 409);
        }

        $reserva = DB::transaction(function () use ($libro, $request) {
            $libro->decrement('ejemplares_disponibles');

            return Reserva::create([
                'usuario_id' => $request->user()->id,
                'libro_id' => $libro->id,
                'fecha' => now()->toDateString(),
                'estado' => 'activa',
            ]);
        });

        return response()->json($reserva, 201);
    }

    public function cancelar(Request $request, $id) {
        $reserva = Reserva::where('id', $id)
            ->where('usuario_id', $request->user()->id)
            ->first();

        if (!$reserva) {
            return response()->json(['mensaje' => 'Reserva no encontrada'], 404);
        }

        if ($reserva->estado == 'cancelada') {
            return response()->json(['mensaje' => 'La reserva ya esaa cancelada'], 409);
        }

        DB::transaction(function () use ($reserva) {
            $reserva->update(['estado' => 'cancelada']);
            Libro::where('id', $reserva->libro_id)->increment('ejemplares_disponibles');
        });

        return response()->json($reserva);
    }
}