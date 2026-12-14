<?php

use App\Http\Controllers\CargaAcademicaController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\SeguimientoAcademicoController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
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

    // Solo Administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('estudiantes', EstudianteController::class)
            ->only(['destroy']);

        Route::resource('docentes', DocenteController::class)
            ->except(['destroy']);
        Route::patch('docentes/{docente}/estado', [DocenteController::class, 'cambiarEstado'])
            ->name('docentes.estado');

        Route::resource('usuarios', UsuarioController::class)
            ->except(['show']);
    });

    // Administrador y Secretaría
    Route::middleware('rol:administrador,secretaria')->group(function () {
        Route::resource('estudiantes', EstudianteController::class)
            ->only(['create', 'store', 'edit', 'update']);

        Route::resource('matriculas', MatriculaController::class)
            ->only(['create', 'store', 'edit', 'update']);
    });

    // Cualquier usuario autenticado (Administrador, Secretaría, Docente)
    Route::resource('estudiantes', EstudianteController::class)
        ->only(['index', 'show']);

    Route::patch('matriculas/{matricula}/estado', [MatriculaController::class, 'cambiarEstado'])
        ->name('matriculas.estado');

    Route::resource('matriculas', MatriculaController::class)
        ->only(['index', 'show']);

    Route::get('grados-secciones', [CargaAcademicaController::class, 'index'])
        ->name('carga-academica');

    Route::get('seguimiento-academico', [SeguimientoAcademicoController::class, 'index'])
        ->name('seguimiento.index');
    Route::get('asistencia', [SeguimientoAcademicoController::class, 'asistencia'])
        ->name('seguimiento.asistencia');
    Route::get('notas', [SeguimientoAcademicoController::class, 'notas'])
        ->name('seguimiento.notas');
    Route::post('seguimiento-academico/asistencias', [SeguimientoAcademicoController::class, 'guardarAsistencia'])
        ->name('seguimiento.asistencias.store');
    Route::post('seguimiento-academico/calificaciones', [SeguimientoAcademicoController::class, 'guardarCalificacion'])
        ->name('seguimiento.calificaciones.store');
});