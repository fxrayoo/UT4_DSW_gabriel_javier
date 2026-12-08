<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/actividades', [ActividadController::class, 'index']);
Route::get('/actividades/{id}', [ActividadController::class, 'show']);
Route::post('/actividades', [ActividadController::class, 'store']);

Route::get('/mi-perfil', [PerfilController::class, 'perfil']);
Route::get('/mis-actividades', [PerfilController::class, 'misActividades']);

Route::post('/inscripciones', [InscripcionController::class, 'store']);
Route::patch('/inscripciones/{id}/cancelar', [InscripcionController::class, 'cancelar']);
