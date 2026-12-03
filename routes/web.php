<?php

use App\Http\Controllers\EstudianteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocenteController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('estudiantes', EstudianteController::class);

Route::resource('docentes', DocenteController::class)
    ->except(['destroy']);

Route::patch('docentes/{docente}/estado',
    [DocenteController::class, 'cambiarEstado'])
    ->name('docentes.estado');