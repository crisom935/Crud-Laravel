<?php

use Illuminate\Support\Facades\Route;
// Importamos los controladores (TIENEN QUE ESTAR AQUÍ LOS DOS)
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController; // <--- TE FALTABA ESTA LÍNEA

// Ruta de Inicio (Tu perfil)
Route::get('/', [PageController::class, 'home'])->name('home');

// Rutas del CRUD de Proyectos (Resource crea las 7 rutas mágicas)
Route::resource('proyectos', ProjectController::class);