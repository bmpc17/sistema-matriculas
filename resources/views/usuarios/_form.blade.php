<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nombre *</label>
        <input type="text" name="name" value="{{ old('name', $usuario->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Correo electrónico *</label>
        <input type="email" name="email" value="{{ old('email', $usuario->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label class="form-label fw-semibold">Rol *</label>
        <select name="rol" class="form-select @error('rol') is-invalid @enderror">
            <option value="">Selecciona un rol…</option>
            @foreach (\App\Models\User::ROLES as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected(old('rol', $usuario->rol) === $clave)>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>
        @error('rol')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Contraseña</label>
        <input type="password" name="password" autocomplete="new-password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Confirmar contraseña</label>
        <input type="password" name="password_confirmation" autocomplete="new-password"
               class="form-control">
    </div>
</div>