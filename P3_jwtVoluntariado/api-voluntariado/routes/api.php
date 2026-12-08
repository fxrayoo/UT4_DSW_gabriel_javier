<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\OportunidadController;
use Illuminate\Support\Facades\Route;

// Públicas
Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('/oportunidades', [OportunidadController::class, 'index']);
Route::get('/oportunidades/{id}', [OportunidadController::class, 'show']);

// Protegidas con JWT
Route::middleware('jwt')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/inscripciones', [InscripcionController::class, 'index']);
    Route::post('/inscripciones', [InscripcionController::class, 'store']);
    Route::patch('/inscripciones/{id}/cancelar', [InscripcionController::class, 'cancelar']);
    Route::post('/oportunidades', [OportunidadController::class, 'store']);
});
