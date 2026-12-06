<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParadaController;

Route::get('/paradas', [ParadaController::class, 'index']);
Route::get('/paradas/{id}', [ParadaController::class, 'show']);