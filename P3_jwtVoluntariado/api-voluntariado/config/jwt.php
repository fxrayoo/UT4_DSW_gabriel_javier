<?php

// Configuración del JWT (todo sale del .env)
return [
    'clave' => env('JWT_SECRET'),
    'algoritmo' => 'HS256',
    'emisor' => env('JWT_EMISOR', 'api-voluntariado'),
    'audiencia' => env('JWT_AUDIENCIA', 'jwt-voluntariado'),
    'ttl' => (int) env('JWT_TTL', 3600), // segundos
    'tolerancia' => (int) env('JWT_TOLERANCIA', 5), // segundos de margen de reloj
];
