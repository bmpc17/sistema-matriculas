@extends('layouts.app')

@section('titulo', 'Ficha del Docente')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $docente->apellidos }}, {{ $docente->nombres }}</h1>
            <p class="text-muted mb-0">
                <span class="me-2">{{ $docente->especialidad }}</span>
                <x-estado :activo="$docente->activo" />
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('carga-academica', ['docente' => $docente->id]) }}" class="btn btn-outline-primary">
                <i class="bi bi-diagram-3 me-1"></i> Ver carga académica
            </a>

            <a href="{{ route('docentes.edit', $docente) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Editar
            </a>

            <form method="POST" action="{{ route('docentes.estado', $docente) }}"
                  onsubmit="return confirm('¿Cambiar el estado de este docente?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn {{ $docente->activo ? 'btn-outline-danger' : 'btn-outline-success' }}">
                    <i class="bi {{ $docente->activo ? 'bi-person-slash' : 'bi-person-check' }} me-1"></i>
                    {{ $docente->activo ? 'Desactivar' : 'Activar' }}
                </button>
            </form>

            <a href="{{ route('docentes.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Volver al listado
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-person-badge me-2 text-primary"></i>Datos del Docente
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted d-block">DNI</small>
                    <strong>{{ $docente->dni }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Código de plaza</small>
                    <strong>{{ $docente->codigo_plaza }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Cuenta de usuario vinculada</small>
                    <strong>{{ $docente->user?->email ?? 'Sin cuenta vinculada' }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-calendar-check me-2 text-success"></i>Próximas Matrículas Asignadas
        </div>
        <div class="card-body">
            @forelse ($proximas as $matricula)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <strong>{{ $matricula->estudiante->apellidos }}, {{ $matricula->estudiante->nombres }}</strong>
                        <span class="text-muted ms-2">
                            · {{ $matricula->gradoSeccion->grado }} "{{ $matricula->gradoSeccion->seccion }}"
                        </span>
                        <div class="small text-muted">
                            Fecha: {{ $matricula->fecha_hora->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    <span class="badge bg-secondary text-uppercase">{{ $matricula->estado }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">No tiene matrículas próximas programadas.</p>
            @endforelse
        </div>
    </div>
@endsection