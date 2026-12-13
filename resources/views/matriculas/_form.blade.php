<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Estudiante *</label>
        <select name="estudiante_id" class="form-select @error('estudiante_id') is-invalid @enderror">
            <option value="">Selecciona un estudiante…</option>
            @foreach ($estudiantes as $e)
                <option value="{{ $e->id }}"
                    @selected(old('estudiante_id', $matricula->estudiante_id) == $e->id)>
                    {{ $e->apellidos }}, {{ $e->nombres }} · DNI {{ $e->dni }}
                </option>
            @endforeach
        </select>
        @error('estudiante_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Grado y Sección *</label>
        <select name="grado_seccion_id" class="form-select @error('grado_seccion_id') is-invalid @enderror">
            <option value="">Selecciona grado y sección…</option>
            @foreach ($secciones as $s)
                @php
                    $capacidad = $s->capacidad ?? 30;
                    $libres = max(0, $capacidad - ($s->ocupadas_count ?? 0));
                @endphp
                <option value="{{ $s->id }}"
                    @selected(old('grado_seccion_id', $matricula->grado_seccion_id) == $s->id)>
                    {{ $s->grado }} "{{ $s->seccion }}" ({{ $libres }} vacantes libres)
                </option>
            @endforeach
        </select>
        @error('grado_seccion_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Docente tutor *</label>
        <select name="docente_id" class="form-select @error('docente_id') is-invalid @enderror">
            <option value="">Selecciona un docente activo…</option>
            @foreach ($docentes as $d)
                <option value="{{ $d->id }}"
                    @selected(old('docente_id', $matricula->docente_id) == $d->id)>
                    {{ $d->apellidos }}, {{ $d->nombres }} · {{ $d->especialidad }}
                </option>
            @endforeach
        </select>
        @error('docente_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Año lectivo *</label>
        <input type="number" name="anio_lectivo"
               value="{{ old('anio_lectivo', $matricula->anio_lectivo ?? now()->year) }}"
               class="form-control @error('anio_lectivo') is-invalid @enderror">
        @error('anio_lectivo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Fecha de matrícula *</label>
        <input type="date" name="fecha_matricula"
               value="{{ old('fecha_matricula', $matricula->fecha_matricula?->toDateString() ?? today()->toDateString()) }}"
               class="form-control @error('fecha_matricula') is-invalid @enderror">
        @error('fecha_matricula')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Observaciones</label>
        <input type="text" name="observaciones" maxlength="255"
               value="{{ old('observaciones', $matricula->observaciones) }}"
               placeholder="Opcional: traslado, documentos pendientes, etc."
               class="form-control @error('observaciones') is-invalid @enderror">
        @error('observaciones')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>