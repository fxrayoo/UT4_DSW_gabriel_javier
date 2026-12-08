<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;

class VerificarJwt
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['mensaje' => 'No autenticado'], 401);
        }

        $usuario = (new JwtService())->verificar($token);

        if (!$usuario) {
            return response()->json(['mensaje' => 'Token no válido'], 401);
        }

        // A partir de aquí $request->user() es el dueño del token
        $request->setUserResolver(fn () => $usuario);

        return $next($request);
    }
}
