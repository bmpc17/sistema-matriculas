@extends('layouts.app')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-person-plus-fill me-2 text-primary"></i>Nuevo usuario
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('usuarios.store') }}" novalidate>
                @csrf
                @include('usuarios._form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Guardar
                    </button>
                    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection