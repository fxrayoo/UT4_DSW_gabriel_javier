<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\Controller;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/catalogo', [CatalogoController::class, 'catalogo']);
Route::get('/agenda', [CatalogoController::class, 'agenda']);
Route::get('/agenda/{id}', [CatalogoController::class, 'actividad']);