@extends('layouts.app')

@section('titulo', 'Grados, Secciones y Carga Docente')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-0">Grados, Secciones y Carga Docente</h1>
            <p class="text-muted mb-0">Disponibilidad de vacantes y nómina asignada por docente</p>
        </div>
    </div>

    {{-- Filtro por Docente y Año Lectivo --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('carga-academica') }}" class="row g-3 align-items-end">
                @unless ($esDocente)
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Docente tutor</label>
                        <select name="docente" class="form-select" onchange="this.form.submit()">
                            @foreach ($docentes as $d)
                                <option value="{{ $d->id }}" @selected($d->id === $docente->id)>
                                    {{ $d->apellidos }}, {{ $d->nombres }} · {{ $d->especialidad }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endunless

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Año lectivo</label>
                    <select name="anio" class="form-select" onchange="this.form.submit()">
                        @foreach (range(now()->year - 1, now()->year + 1) as $y)
                            <option value="{{ $y }}" @selected($y === $anio)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <a href="{{ route('carga-academica', ['docente' => $docente->id, 'anio' => $anio - 1]) }}"
                       class="btn btn-outline-secondary">← Año anterior</a>
                    <a href="{{ route('carga-academica', ['docente' => $docente->id, 'anio' => $anio + 1]) }}"
                       class="btn btn-outline-secondary">Año siguiente →</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Resumen de vacantes por Grado y Sección --}}
    <h2 class="h5 fw-bold mb-3">Disponibilidad de Vacantes · Año {{ $anio }}</h2>
    <div class="row g-3 mb-4">
        @foreach ($secciones as $sec)
            @php
                $capacidad = $sec->capacidad ?? 30;
                $ocupadas  = $sec->ocupadas_count ?? 0;
                $libres    = max(0, $capacidad - $ocupadas);
            @endphp
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold">{{ $sec->grado }} "{{ $sec->seccion }}"</span>
                            <span class="badge {{ $libres > 0 ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis' }}">
                                {{ $libres }} libres
                            </span>
                        </div>
                        <p class="small text-muted mb-2">
                            {{ $ocupadas }} matriculados de {{ $capacidad }} vacantes
                        </p>
                        @if (auth()->user()->tieneRol('administrador', 'secretaria') && $libres > 0)
                            <a href="{{ route('matriculas.create', [
                                'seccion' => $sec->id,
                                'docente' => $docente->id,
                                'anio'    => $anio,
                            ]) }}" class="btn btn-sm btn-outline-primary w-100">
                                + Matricular aquí
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Nómina de estudiantes a cargo del docente --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-bold">
                Nómina asignada a {{ $docente->nombres }} {{ $docente->apellidos }} ({{ $docente->especialidad }})
            </span>
            <span class="badge bg-primary">{{ $matriculas->count() }} estudiantes</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Estudiante</th>
                        <th>DNI</th>
                        <th>Grado y Sección</th>
                        <th>Estado</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($matriculas as $m)
                        <tr>
                            <td class="fw-semibold">{{ $m->estudiante->apellidos }}, {{ $m->estudiante->nombres }}</td>
                            <td>{{ $m->estudiante->dni }}</td>
                            <td>{{ $m->gradoSeccion->grado ?? '' }} "{{ $m->gradoSeccion->seccion ?? '' }}"</td>
                            <td><x-estado-matricula :estado="$m->estado" /></td>
                            <td class="text-end">
                                <a href="{{ route('matriculas.show', $m) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No hay estudiantes asignados a este docente en el año {{ $anio }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection