<?php

use App\Http\Controllers\GatewayController;
use Illuminate\Support\Facades\Route;

Route::middleware(['correlacion', 'throttle:gateway'])->group(function () {
    // Propios de la Gateway
    Route::get('/health', [GatewayController::class, 'health']);
    Route::get('/servicios/estado', [GatewayController::class, 'estadoServicios']);

    // Todo lo demás pasa por el registro de destinos
    Route::any('/{servicio}/{id?}', [GatewayController::class, 'reenviar'])
        ->where('servicio', '[a-z]+')
        ->where('id', '[0-9]+');
});
