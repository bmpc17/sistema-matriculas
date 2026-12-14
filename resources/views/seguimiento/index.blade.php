@extends('layouts.app')

@php
    $seccion = $seccionActiva ?? 'ambos';
    $tituloPagina = match ($seccion) {
        'asistencia' => 'Asistencia',
        'notas'      => 'Notas',
        default      => 'Notas y Asistencias',
    };
    $subtituloPagina = match ($seccion) {
        'asistencia' => 'Registro y consulta de asistencia diaria por matrícula confirmada',
        'notas'      => 'Registro y consulta de notas trimestrales por matrícula confirmada',
        default      => 'Registro de asistencia diaria y calificaciones por matrícula',
    };
    $colClass = $seccion === 'ambos' ? 'col-lg-6' : 'col-lg-12';
@endphp

@section('titulo', $tituloPagina)

@section('contenido')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-0">{{ $tituloPagina }}</h1>
            <p class="text-muted mb-0">{{ $subtituloPagina }}</p>
        </div>

        @if ($matriculaSeleccionada && ! auth()->user()?->tieneRol('docente'))
            <a href="{{ route('matriculas.show', $matriculaSeleccionada) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-journal-check me-1"></i> Ver ficha de matrícula #{{ $matriculaSeleccionada->id }}
            </a>
        @endif
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Selector de Matrícula y Fecha --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ $rutaForm ?? route('seguimiento.index') }}" class="row g-3 align-items-end">
                <div class="{{ $seccion === 'notas' ? 'col-md-10' : 'col-md-7' }}">
                    <label class="form-label fw-semibold">Matrícula / Estudiante</label>
                    <select name="matricula_id" class="form-select" onchange="this.form.submit()">
                        @forelse ($matriculas as $m)
                            <option value="{{ $m->id }}" @selected($matriculaSeleccionada?->id === $m->id)>
                                #{{ $m->id }} · {{ $m->estudiante->apellidos }}, {{ $m->estudiante->nombres }}
                                ({{ $m->gradoSeccion->grado ?? '' }} "{{ $m->gradoSeccion->seccion ?? '' }}" · {{ ucfirst($m->estado) }})
                            </option>
                        @empty
                            <option value="">No hay matrículas disponibles</option>
                        @endforelse
                    </select>
                </div>

                @if ($seccion !== 'notas')
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Fecha de asistencia</label>
                        <input type="date" name="fecha" class="form-control" value="{{ $fecha }}" max="{{ now()->toDateString() }}" onchange="this.form.submit()">
                    </div>
                @endif

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i> Cargar
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($matriculaSeleccionada)
        @php
            $bloqueada       = ! $matriculaSeleccionada->esEditable();
            $esDocente       = auth()->user()?->tieneRol('docente');
            $puedeAsistir    = ! $bloqueada && $esDocente;
            $puedeCalificar  = ! $bloqueada && $esDocente;
            $calActual       = $calificaciones->first();
        @endphp

        @if ($bloqueada)
            <div class="alert alert-warning d-flex align-items-center" role="alert">
                <i class="bi bi-lock-fill me-2"></i>
                Esta matrícula está en estado <strong>{{ ucfirst($matriculaSeleccionada->estado) }}</strong>; solo se permite consulta.
            </div>
        @endif

        <div class="row g-4">
            {{-- Columna Asistencias --}}
            @if ($seccion !== 'notas')
                <div class="{{ $colClass }}">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-calendar-check me-2 text-primary"></i>Asistencia ({{ \Illuminate\Support\Carbon::parse($fecha)->format('d/m/Y') }})
                        </div>
                        <div class="card-body">
                            @if ($puedeAsistir)
                                <form method="POST" action="{{ route('seguimiento.asistencias.store') }}" class="row g-2 mb-4">
                                    @csrf
                                    <input type="hidden" name="matricula_id" value="{{ $matriculaSeleccionada->id }}">
                                    <input type="hidden" name="fecha" value="{{ $fecha }}">

                                    <div class="col-md-5">
                                        <label class="form-label small fw-semibold">Estado</label>
                                        <select name="estado" class="form-select form-select-sm">
                                            @foreach (\App\Models\Asistencia::ESTADOS as $est)
                                                <option value="{{ $est }}">{{ ucfirst($est) }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-7">
                                        <label class="form-label small fw-semibold">Observación</label>
                                        <input type="text" name="observacion" class="form-control form-control-sm" placeholder="Opcional">
                                    </div>

                                    <div class="col-12 mt-2">
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check2 me-1"></i> Guardar asistencia
                                        </button>
                                    </div>
                                </form>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Estado</th>
                                            <th>Observación</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($matriculaSeleccionada->asistencias->sortByDesc('fecha') as $asist)
                                            <tr>
                                                <td>{{ $asist->fecha->format('d/m/Y') }}</td>
                                                <td><span class="badge bg-secondary">{{ ucfirst($asist->estado) }}</span></td>
                                                <td class="text-muted small">{{ $asist->observacion ?: '—' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted py-3">Sin asistencias registradas.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Columna Calificaciones --}}
            @if ($seccion !== 'asistencia')
                <div class="{{ $colClass }}">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-award me-2 text-primary"></i>Calificaciones
                        </div>
                        <div class="card-body">
                            @if ($puedeCalificar)
                                <form method="POST" action="{{ route('seguimiento.calificaciones.store') }}" class="row g-2 mb-4">
                                    @csrf
                                    <input type="hidden" name="matricula_id" value="{{ $matriculaSeleccionada->id }}">

                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Trimestre 1</label>
                                        <input type="number" step="0.5" min="0" max="20" name="trimestre_1"
                                               class="form-control form-control-sm"
                                               value="{{ old('trimestre_1', $calActual?->trimestre_1) }}" placeholder="0 - 20">
                                    </div>

                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Trimestre 2</label>
                                        <input type="number" step="0.5" min="0" max="20" name="trimestre_2"
                                               class="form-control form-control-sm"
                                               value="{{ old('trimestre_2', $calActual?->trimestre_2) }}" placeholder="0 - 20">
                                    </div>

                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Trimestre 3</label>
                                        <input type="number" step="0.5" min="0" max="20" name="trimestre_3"
                                               class="form-control form-control-sm"
                                               value="{{ old('trimestre_3', $calActual?->trimestre_3) }}" placeholder="0 - 20">
                                    </div>

                                    <div class="col-12">
                                        <input type="text" name="observacion" class="form-control form-control-sm"
                                               value="{{ old('observacion', $calActual?->observacion) }}" placeholder="Observación opcional">
                                    </div>

                                    <div class="col-12 mt-2">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="bi bi-check2-circle me-1"></i> Guardar notas
                                        </button>
                                    </div>
                                </form>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">Trimestre 1</th>
                                            <th class="text-center">Trimestre 2</th>
                                            <th class="text-center">Trimestre 3</th>
                                            <th class="text-center">Promedio final</th>
                                            <th class="text-end">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($calificaciones as $cal)
                                            <tr>
                                                <td class="text-center">{{ !is_null($cal->trimestre_1) ? number_format($cal->trimestre_1, 1) : '—' }}</td>
                                                <td class="text-center">{{ !is_null($cal->trimestre_2) ? number_format($cal->trimestre_2, 1) : '—' }}</td>
                                                <td class="text-center">{{ !is_null($cal->trimestre_3) ? number_format($cal->trimestre_3, 1) : '—' }}</td>
                                                <td class="text-center fw-bold">
                                                    {{ !is_null($cal->promedio) ? number_format($cal->promedio, 2) : '—' }}
                                                </td>
                                                <td class="text-end">
                                                    @php
                                                        $badge = match ($cal->estado_final) {
                                                            'Aprobado'    => 'bg-success',
                                                            'Desaprobado' => 'bg-danger',
                                                            default       => 'bg-secondary',
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $badge }}">{{ $cal->estado_final }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3">Sin calificaciones registradas.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif
@endsection