@extends('layouts.app')

@section('titulo', 'Acceso denegado')

@section('contenido')
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card border-danger shadow-sm">
                <div class="card-header bg-danger text-white fw-bold">
                    <i class="bi bi-shield-lock-fill me-2"></i>403 · Acceso denegado
                </div>
                <div class="card-body">
                    <p class="mb-2">{{ $exception->getMessage() ?: 'No tienes permiso para ver esta página.' }}</p>
                    <p class="text-muted small mb-4">
                        Tu rol actual es: <strong>{{ auth()->user()?->nombreRol() }}</strong>.
                    </p>
                    <a href="{{ route('inicio') }}" class="btn btn-outline-danger">
                        <i class="bi bi-house-door me-1"></i> Volver al inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection