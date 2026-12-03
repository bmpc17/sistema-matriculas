@extends('layouts.app')

@section('titulo', 'Docentes')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-0">Docentes</h1>
            <p class="text-muted mb-0">{{ $docentes->total() }} docentes encontrados</p>
        </div>
        <a href="{{ route('docentes.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i> Registrar docente
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('docentes.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input type="search" name="buscar" value="{{ $buscar }}" class="form-control"
                           placeholder="Apellido, DNI o código de plaza...">
                </div>
                <div class="col-md-4">
                    <select name="especialidad" class="form-select">
                        <option value="">Todas las especialidades</option>
                        @foreach (\App\Models\Docente::ESPECIALIDADES as $esp)
                            <option value="{{ $esp }}" @selected($especialidad === $esp)>
                                {{ $esp }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="estado" class="form-select">
                        <option value="activos" @selected($estado === 'activos')>Activos</option>
                        <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
                        <option value="todos" @selected($estado === 'todos')>Todos</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Código / Plaza</th>
                        <th>Apellidos y nombres</th>
                        <th>Especialidad</th>
                        <th>Matrículas</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($docentes as $docente)
                        <tr>
                            <td class="fw-semibold">{{ $docente->codigo_plaza }}</td>
                            <td>{{ $docente->apellidos }}, {{ $docente->nombres }}</td>
                            <td>{{ $docente->especialidad }}</td>
                            <td>{{ $docente->matriculas_count }}</td>
                            <td><x-estado :activo="$docente->activo" /></td>
                            <td class="text-end">
                                <a href="{{ route('docentes.show', $docente) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye me-1"></i> Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No se encontraron docentes con los filtros aplicados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($docentes->hasPages())
            <div class="card-footer bg-white">
                {{ $docentes->links('pagination::simple-bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection