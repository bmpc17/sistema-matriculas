@extends('layouts.app')

@section('titulo', 'Usuarios del sistema')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-0">Usuarios del sistema</h1>
            <p class="text-muted mb-0">Gestión de cuentas y roles de acceso</p>
        </div>
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i> Nuevo usuario
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Ficha de docente</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $u)
                        <tr>
                            <td class="fw-semibold">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                    {{ $u->nombreRol() }}
                                </span>
                            </td>
                            <td>{{ $u->docente?->apellidos ?? '—' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('usuarios.edit', $u) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square me-1"></i> Editar
                                    </a>

                                    @unless ($u->is(auth()->user()))
                                        <form method="POST" action="{{ route('usuarios.destroy', $u) }}"
                                              onsubmit="return confirm('¿Eliminar a este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i> Eliminar
                                            </button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($usuarios->hasPages())
            <div class="card-footer bg-white">
                {{ $usuarios->links() }}
            </div>
        @endif
    </div>
@endsection