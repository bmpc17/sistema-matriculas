@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-pencil-square me-2 text-warning"></i>Editar usuario
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('usuarios.update', $usuario) }}" novalidate>
                @csrf
                @method('PUT')

                @include('usuarios._form')

                <div class="form-text mt-2">
                    <i class="bi bi-info-circle me-1"></i>Deja las contraseñas vacías para conservar la actual.
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Actualizar
                    </button>
                    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection