<?php

use App\Http\Controllers\DocenteController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    // Solo Administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('estudiantes', EstudianteController::class)
            ->only(['destroy']);

        Route::resource('docentes', DocenteController::class)
            ->except(['destroy']);
        Route::patch('docentes/{docente}/estado',
            [DocenteController::class, 'cambiarEstado'])
            ->name('docentes.estado');
    });

    // Administrador y Secretaría
    Route::middleware('rol:administrador,secretaria')->group(function () {
        Route::resource('estudiantes', EstudianteController::class)
            ->only(['create', 'store', 'edit', 'update']);
    });

    // Cualquier usuario autenticado (Administrador, Secretaría, Docente)
    Route::resource('estudiantes', EstudianteController::class)
        ->only(['index', 'show']);
});