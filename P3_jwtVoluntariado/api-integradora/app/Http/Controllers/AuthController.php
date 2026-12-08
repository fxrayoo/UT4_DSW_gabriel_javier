<?php

namespace App\Http\Controllers;

use App\Services\VoluntariadoService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $servicio = new VoluntariadoService();

        return $this->reenviar(fn () => $servicio->login($datos['email'], $datos['password']));
    }
}
