@extends('layouts.app')

@section('titulo', 'Ficha de Matrícula')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                Matrícula #{{ $matricula->id }}
                <small class="text-muted fs-6">· Año {{ $matricula->fecha_hora?->year ?? now()->year }}</small>
            </h1>
            <x-estado-matricula :estado="$matricula->estado" />
        </div>

        <a href="{{ route('matriculas.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Volver al listado
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3 text-muted">Estudiante</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('estudiantes.show', $matricula->estudiante) }}" class="fw-semibold text-decoration-none">
                        {{ $matricula->estudiante->apellidos }}, {{ $matricula->estudiante->nombres }}
                    </a>
                    <span class="text-muted">· DNI {{ $matricula->estudiante->dni }}</span>
                </dd>

                <dt class="col-sm-3 text-muted">Grado y Sección</dt>
                <dd class="col-sm-9">
                    {{ $matricula->gradoSeccion->grado ?? '' }} "{{ $matricula->gradoSeccion->seccion ?? '' }}"
                </dd>

                <dt class="col-sm-3 text-muted">Docente tutor</dt>
                <dd class="col-sm-9">
                    {{ $matricula->docente->nombres }} {{ $matricula->docente->apellidos }}
                    <span class="text-muted">· {{ $matricula->docente->especialidad }}</span>
                </dd>

                <dt class="col-sm-3 text-muted">Fecha de matrícula</dt>
                <dd class="col-sm-9 mb-0">
                    {{ $matricula->fecha_hora?->format('d/m/Y H:i') ?? $matricula->created_at?->format('d/m/Y') }}
                </dd>
            </dl>
        </div>

        <div class="card-footer bg-white d-flex flex-wrap gap-2">
            @can('cambiarEstado', $matricula)
                @if ($matricula->estado !== \App\Models\Matricula::ESTADO_CANCELADA)
                    <form method="POST" action="{{ route('matriculas.estado', $matricula) }}"
                        onsubmit="return confirm('¿Seguro que deseas cancelar esta matrícula?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="{{ \App\Models\Matricula::ESTADO_CANCELADA }}">
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle me-1"></i> Cancelar matrícula
                        </button>
                    </form>
                @endif
            @endcan

            @if ($matricula->esEditable() && auth()->user()->tieneRol('administrador', 'secretaria'))
                <a href="{{ route('matriculas.edit', $matricula) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Editar
                </a>
            @endif
        </div>
    </div>
@endsection