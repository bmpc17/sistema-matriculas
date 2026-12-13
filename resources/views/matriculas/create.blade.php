@extends('layouts.app')

@section('titulo', 'Registrar matrícula')

@section('contenido')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-journal-plus me-2 text-primary"></i>Registrar matrícula
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('matriculas.store') }}" novalidate>
                @csrf
                @include('matriculas._form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Guardar matrícula
                    </button>
                    <a href="{{ route('matriculas.index') }}" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection