<?php

use App\Http\Controllers\IncidenciaController;
use App\Http\Controllers\MovilidadController;
use Illuminate\Support\Facades\Route;

Route::get('/movilidad', [MovilidadController::class, 'movilidad']);
Route::get('/rutas/{id}/detalle', [MovilidadController::class, 'detalle']);
Route::get('/incidencias-activas', [MovilidadController::class, 'incidenciasActivas']);
Route::post('/incidencias', [IncidenciaController::class, 'store']);
Route::patch('/incidencias/{id}', [IncidenciaController::class, 'update']);
