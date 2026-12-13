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

    <div class="col-md-6">
        <label class="form-label fw-semibold">Fecha y hora de matrícula *</label>
        <input type="datetime-local" name="fecha_hora"
               value="{{ old('fecha_hora', $matricula->fecha_hora?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}"
               class="form-control @error('fecha_hora') is-invalid @enderror">
        @error('fecha_hora')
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