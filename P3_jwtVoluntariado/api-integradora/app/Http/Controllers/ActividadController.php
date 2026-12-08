<?php

namespace App\Http\Controllers;

use App\Services\VoluntariadoService;
use Illuminate\Http\Request;

class ActividadController extends Controller
{
    public function index(Request $request)
    {
        $servicio = new VoluntariadoService();
        $filtros = $request->only(['fecha', 'estado']);

        return $this->reenviar(fn () => $servicio->oportunidades($filtros));
    }

    public function show($id)
    {
        $servicio = new VoluntariadoService();

        return $this->reenviar(fn () => $servicio->oportunidad($id));
    }

    // Solo el gestor puede; el rol lo comprueba el servicio
    public function store(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return $this->sinToken();
        }

        $servicio = new VoluntariadoService();

        return $this->reenviar(fn () => $servicio->crearOportunidad($token, $request->all()));
    }
}
