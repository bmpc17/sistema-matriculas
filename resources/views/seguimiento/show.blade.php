@php
        $totalAsistencias = $matricula->asistencias?->count() ?? 0;
        $totalNotas       = $matricula->calificaciones?->count() ?? 0;
        $promedioNotas    = $totalNotas > 0 ? $matricula->calificaciones->avg('nota') : null;
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-bold">
                <i class="bi bi-clipboard-data me-2 text-primary"></i>Resumen académico
            </span>
            <a href="{{ route('seguimiento.index', ['matricula_id' => $matricula->id]) }}" class="btn btn-sm btn-outline-primary">
                Gestionar notas y asistencias
            </a>
        </div>
        <div class="card-body">
            <div class="row text-center g-3">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <div class="text-muted small">Asistencias registradas</div>
                        <div class="h4 fw-bold mb-0">{{ $totalAsistencias }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <div class="text-muted small">Calificaciones registradas</div>
                        <div class="h4 fw-bold mb-0">{{ $totalNotas }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <div class="text-muted small">Promedio general</div>
                        <div class="h4 fw-bold mb-0 {{ !is_null($promedioNotas) ? ($promedioNotas >= 11 ? 'text-success' : 'text-danger') : '' }}">
                            {{ !is_null($promedioNotas) ? number_format($promedioNotas, 2) : '—' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>