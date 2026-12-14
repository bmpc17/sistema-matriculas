@extends('layouts.app')

@section('titulo', auth()->user()->tieneRol('docente') ? 'Estudiantes Matriculados' : 'Matrículas')

@section('contenido')
    @php
        $esDocente = auth()->user()->tieneRol('docente');
    @endphp

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-0">
                @if ($esDocente)
                    Estudiantes Matriculados
                @else
                    Gestión de Matrículas
                @endif
            </h1>
            <p class="text-muted mb-0">
                @if ($esDocente)
                    Consulta de alumnos matriculados confirmados de tu carga asignada
                @else
                    Registro y seguimiento de matrículas escolares
                @endif
            </p>
        </div>

        <div class="d-flex gap-2">
            @unless ($esDocente)
                <a href="{{ route('matriculas.index', ['fecha' => today()->toDateString()]) }}" class="btn btn-outline-primary">
                    <i class="bi bi-calendar-check me-1"></i> Matrículas de hoy
                </a>
                @if (auth()->user()->tieneRol('administrador', 'secretaria'))
                    <a href="{{ route('matriculas.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Registrar matrícula
                    </a>
                @endif
            @endunless
        </div>
    </div>

    {{-- Formulario de filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('matriculas.index') }}" class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Fecha</label>
                    <input type="date" name="fecha" value="{{ request('fecha') }}" class="form-control form-control-sm">
                </div>

                @unless ($esDocente)
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Docente tutor</label>
                        <select name="docente" class="form-select form-select-sm">
                            <option value="">Todos</option>
                            @foreach ($docentes as $d)
                                <option value="{{ $d->id }}" @selected(request('docente') == $d->id)>
                                    {{ $d->apellidos }} · {{ $d->especialidad }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Estado</label>
                        <select name="estado" class="form-select form-select-sm">
                            <option value="">Todos</option>
                            @foreach (\App\Models\Matricula::ESTADOS as $e)
                                <option value="{{ $e }}" @selected(request('estado') === $e)>
                                    {{ ucfirst($e) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endunless

                <div class="{{ $esDocente ? 'col-md-7' : 'col-md-3' }}">
                    <label class="form-label small fw-semibold">Estudiante</label>
                    <input type="search" name="buscar" placeholder="Apellidos o DNI"
                           value="{{ request('buscar') }}" class="form-control form-control-sm">
                </div>

                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i> Filtrar
                    </button>
                    <a href="{{ route('matriculas.index') }}" class="btn btn-sm btn-outline-secondary" title="Quitar filtros">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla de resultados --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Estudiante</th>
                        <th>Grado y Sección</th>
                        <th>Docente tutor</th>
                        <th>Estado</th>
                        @if (! $esDocente)
                            <th class="text-end">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($matriculas as $matricula)
                        <tr>
                            <td>{{ $matricula->fecha_hora?->format('d/m/Y') ?? $matricula->created_at?->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $matricula->estudiante->apellidos }}, {{ $matricula->estudiante->nombres }}</div>
                                <small class="text-muted">DNI: {{ $matricula->estudiante->dni }}</small>
                            </td>
                            <td>
                                {{ $matricula->gradoSeccion->grado ?? '' }} "{{ $matricula->gradoSeccion->seccion ?? '' }}"
                                @if ($matricula->fecha_hora)
                                    <small class="text-muted d-block">Año {{ $matricula->fecha_hora->year }}</small>
                                @endif
                            </td>
                            <td>
                                <div>{{ $matricula->docente->apellidos }}</div>
                                <small class="text-muted">{{ $matricula->docente->especialidad }}</small>
                            </td>
                            <td>
                                <x-estado-matricula :estado="$matricula->estado" />
                            </td>
                            @if (! $esDocente)
                                <td class="text-end">
                                    <a href="{{ route('matriculas.show', $matricula) }}" class="btn btn-sm btn-outline-primary">
                                        Ver
                                    </a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $esDocente ? 5 : 6 }}" class="text-center text-muted py-4">
                                No hay matrículas registradas con esos filtros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($matriculas->hasPages())
            <div class="card-footer bg-white">
                {{ $matriculas->links() }}
            </div>
        @endif
    </div>
@endsection