<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActividadController;

Route::get('/actividades', [ActividadController::class, 'index']);
Route::get('/actividades/{id}', [ActividadController::class, 'show']);