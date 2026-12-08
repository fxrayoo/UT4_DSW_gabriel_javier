<?php

namespace App\Http\Controllers;

use App\Services\VoluntariadoService;
use Illuminate\Http\Request;

class InscripcionController extends Controller
{
    public function store(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return $this->sinToken();
        }

        $datos = $request->validate([
            'oportunidad_id' => 'required|integer',
        ]);

        $servicio = new VoluntariadoService();

        return $this->reenviar(fn () => $servicio->inscribir($token, $datos['oportunidad_id']));
    }

    public function cancelar(Request $request, $id)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return $this->sinToken();
        }

        $servicio = new VoluntariadoService();

        return $this->reenviar(fn () => $servicio->cancelar($token, $id));
    }
}
