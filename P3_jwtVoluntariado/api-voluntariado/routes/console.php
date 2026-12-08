<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Genera JWT_SECRET en el .env
Artisan::command('jwt:clave', function () {
    $clave = bin2hex(random_bytes(32));
    $ruta = base_path('.env');
    $env = file_get_contents($ruta);

    if (preg_match('/^JWT_SECRET=.*$/m', $env)) {
        $env = preg_replace('/^JWT_SECRET=.*$/m', 'JWT_SECRET=' . $clave, $env);
    } else {
        $env .= "\nJWT_SECRET=" . $clave . "\n";
    }

    file_put_contents($ruta, $env);
    $this->info('JWT_SECRET generado');
})->purpose('Genera la clave de firma del JWT');
