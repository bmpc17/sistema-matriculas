<?php

use App\Http\Controllers\DocenteController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/login', [SesionController::class, 'create'])->name('login');
Route::post('/login', [SesionController::class, 'store'])->name('login.store');
Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');

Route::resource('estudiantes', EstudianteController::class);

Route::resource('docentes', DocenteController::class)
    ->except(['destroy']);

Route::patch('docentes/{docente}/estado', [DocenteController::class, 'cambiarEstado'])
    ->name('docentes.estado');