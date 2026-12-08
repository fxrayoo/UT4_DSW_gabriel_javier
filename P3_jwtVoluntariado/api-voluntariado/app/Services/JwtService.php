<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    // Crea y firma un token para el usuario
    public function emitir(User $usuario)
    {
        $ahora = time();

        $claims = [
            'iss' => config('jwt.emisor'),
            'aud' => config('jwt.audiencia'),
            'sub' => (string) $usuario->id,
            'iat' => $ahora,
            'exp' => $ahora + config('jwt.ttl'),
        ];

        return JWT::encode($claims, config('jwt.clave'), config('jwt.algoritmo'));
    }

    // Verifica firma y claims. Devuelve el usuario o null si algo falla
    public function verificar($token)
    {
        JWT::$leeway = config('jwt.tolerancia');

        try {
            // El algoritmo va fijo: no se fía de la cabecera del token
            $claims = JWT::decode($token, new Key(config('jwt.clave'), config('jwt.algoritmo')));
        } catch (\Throwable $e) {
            return null;
        }

        if (($claims->iss ?? null) !== config('jwt.emisor')) {
            return null;
        }

        $audiencia = $claims->aud ?? null;
        $audiencia = is_array($audiencia) ? $audiencia : [$audiencia];
        if (!in_array(config('jwt.audiencia'), $audiencia, true)) {
            return null;
        }

        if (!isset($claims->sub) || !is_string($claims->sub) || !ctype_digit($claims->sub)) {
            return null;
        }
        if (!isset($claims->iat) || !is_int($claims->iat) || !isset($claims->exp) || !is_int($claims->exp)) {
            return null;
        }

        // El sujeto tiene que existir
        return User::find((int) $claims->sub);
    }
}
