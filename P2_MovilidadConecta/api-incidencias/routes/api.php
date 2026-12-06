<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncidenciaController;

Route::get('/incidencias', [IncidenciaController::class, 'index']);
Route::get('/incidencias/{id}', [IncidenciaController::class, 'show']);
Route::post('/incidencias', [IncidenciaController::class, 'store']);
Route::patch('/incidencias/{id}', [IncidenciaController::class, 'update']);