<?php

namespace App\Http\Controllers;

use App\Services\VoluntariadoService;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function perfil(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return $this->sinToken();
        }

        $servicio = new VoluntariadoService();

        return $this->reenviar(fn () => $servicio->perfil($token));
    }

    public function misActividades(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return $this->sinToken();
        }

        $servicio = new VoluntariadoService();

        return $this->reenviar(fn () => $servicio->inscripciones($token));
    }
}
