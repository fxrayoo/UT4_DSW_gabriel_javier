<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AsignarCorrelacion
{
    public function handle(Request $request, Closure $next)
    {
        // Se reutiliza el de la integradora si viene bien formado
        $id = $request->header('X-Correlation-ID');
        if (!$id || !Str::isUuid($id)) {
            $id = (string) Str::uuid();
        }

        $request->attributes->set('correlacion', $id);

        $respuesta = $next($request);
        $respuesta->headers->set('X-Correlation-ID', $id);

        return $respuesta;
    }
}
