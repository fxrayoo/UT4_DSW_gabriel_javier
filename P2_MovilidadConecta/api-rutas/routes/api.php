<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RutaController;

Route::get('/rutas', [RutaController::class, 'index']);
Route::get('/rutas/{id}', [RutaController::class, 'show']);