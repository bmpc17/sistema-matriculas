@extends('layouts.app')

@section('titulo', 'Editar matrícula')

@section('contenido')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-pencil-square me-2 text-primary"></i>Editar matrícula #{{ $matricula->id }}
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('matriculas.update', $matricula) }}" novalidate>
                @csrf
                @method('PUT')
                @include('matriculas._form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Actualizar matrícula
                    </button>
                    <a href="{{ route('matriculas.show', $matricula) }}" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection