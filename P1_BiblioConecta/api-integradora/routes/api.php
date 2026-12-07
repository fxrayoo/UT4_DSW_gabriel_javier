<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ReservaController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/catalogo', [CatalogoController::class, 'catalogo']);
Route::get('/agenda', [CatalogoController::class, 'agenda']);
Route::get('/agenda/{id}', [CatalogoController::class, 'actividad']);
Route::get('/mi-panel', [PanelController::class, 'panel']);
Route::post('/reservas', [ReservaController::class, 'store']);
Route::patch('/reservas/{id}/cancelar', [ReservaController::class, 'cancelar']);