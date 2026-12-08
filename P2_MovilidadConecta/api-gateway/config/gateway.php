<?php

// Registro de destinos autorizados: la Gateway solo habla con lo que está aquí
return [
    'destinos' => [
        'rutas' => [
            'url' => env('RUTAS_URL', 'http://127.0.0.1:8002/api'),
            'recurso' => 'rutas',
            'metodos' => ['GET'],
            'timeout' => (int) env('GATEWAY_TIMEOUT', 3),
        ],
        'paradas' => [
            'url' => env('PARADAS_URL', 'http://127.0.0.1:8003/api'),
            'recurso' => 'paradas',
            'metodos' => ['GET'],
            'timeout' => (int) env('GATEWAY_TIMEOUT', 3),
        ],
        'incidencias' => [
            'url' => env('INCIDENCIAS_URL', 'http://127.0.0.1:8004/api'),
            'recurso' => 'incidencias',
            'metodos' => ['GET', 'POST', 'PATCH'],
            'timeout' => (int) env('GATEWAY_TIMEOUT', 3),
        ],
    ],

    // Peticiones por minuto y por IP antes de devolver 429
    'limite' => (int) env('GATEWAY_LIMITE', 60),
];
