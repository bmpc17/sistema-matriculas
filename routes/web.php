<?php

use App\Http\Controllers\DocenteController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

// Solo para quienes NO han iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quienes SÍ iniciaron sesión
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    Route::resource('estudiantes', EstudianteController::class);

    Route::resource('docentes', DocenteController::class)
        ->except(['destroy']);
    Route::patch('docentes/{docente}/estado', [DocenteController::class, 'cambiarEstado'])
        ->name('docentes.estado');
});