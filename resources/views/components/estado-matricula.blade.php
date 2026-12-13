@props(['estado'])

@php
    $clases = match ($estado) {
        'pendiente'  => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
        'confirmada' => 'bg-success-subtle text-success-emphasis border-success-subtle',
        'culminada'  => 'bg-info-subtle text-info-emphasis border-info-subtle',
        'anulada'    => 'bg-danger-subtle text-danger-emphasis border-danger-subtle',
        default      => 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle',
    };
@endphp

<span class="badge border {{ $clases }}">{{ ucfirst($estado) }}</span>