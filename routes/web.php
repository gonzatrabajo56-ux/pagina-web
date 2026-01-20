<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\RequerimientoController;

// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// CRUD de proyectos
Route::resource('proyectos', ProyectoController::class);

// CRUD de requerimientos dentro de proyectos
Route::resource('proyectos.requerimientos', RequerimientoController::class);

 Route::get('/proyectos/{proyecto}/pdf', [ProyectoController::class, 'exportPdf'])
     ->name('proyectos.pdf');


