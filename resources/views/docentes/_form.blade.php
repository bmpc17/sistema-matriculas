<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">DNI *</label>
        <input type="text" name="dni" maxlength="8"
               value="{{ old('dni', $docente->dni) }}"
               class="form-control @error('dni') is-invalid @enderror"
               placeholder="Ej. 45896321">
        @error('dni')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Código de plaza *</label>
        <input type="text" name="codigo_plaza" maxlength="6"
               value="{{ old('codigo_plaza', $docente->codigo_plaza) }}"
               class="form-control @error('codigo_plaza') is-invalid @enderror"
               placeholder="Ej. 10452">
        @error('codigo_plaza')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Nombres *</label>
        <input type="text" name="nombres"
               value="{{ old('nombres', $docente->nombres) }}"
               class="form-control @error('nombres') is-invalid @enderror">
        @error('nombres')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Apellidos *</label>
        <input type="text" name="apellidos"
               value="{{ old('apellidos', $docente->apellidos) }}"
               class="form-control @error('apellidos') is-invalid @enderror">
        @error('apellidos')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Especialidad / Área *</label>
        <select name="especialidad" class="form-select @error('especialidad') is-invalid @enderror">
            <option value="">Seleccione…</option>
            @foreach (\App\Models\Docente::ESPECIALIDADES as $esp)
                <option value="{{ $esp }}" @selected(old('especialidad', $docente->especialidad) === $esp)>
                    {{ $esp }}
                </option>
            @endforeach
        </select>
        @error('especialidad')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Cuenta de usuario (opcional)</label>
        <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">Sin cuenta vinculada</option>
            @foreach ($cuentas as $cuenta)
                <option value="{{ $cuenta->id }}" @selected(old('user_id', $docente->user_id) == $cuenta->id)>
                    {{ $cuenta->name }} ({{ $cuenta->email }})
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>