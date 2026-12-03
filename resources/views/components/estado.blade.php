@props(['activo'])

@if ($activo)
    <span class="badge bg-success-subtle text-success border border-success-subtle">
        Activo
    </span>
@else
    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
        Inactivo
    </span>
@endif