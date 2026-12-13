<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Matricula extends Model
{
    use HasFactory;

    public const ESTADO_PENDIENTE  = 'pendiente';
    public const ESTADO_CONFIRMADA = 'confirmada';
    public const ESTADO_CANCELADA  = 'cancelada';
    public const ESTADO_CULMINADA  = 'culminada';

    public const ESTADOS = [
        self::ESTADO_PENDIENTE,
        self::ESTADO_CONFIRMADA,
        self::ESTADO_CANCELADA,
        self::ESTADO_CULMINADA,
    ];

    public const ESTADOS_ACTIVOS = [
        self::ESTADO_PENDIENTE,
        self::ESTADO_CONFIRMADA,
    ];

    public const ACCIONES = [
        self::ESTADO_CONFIRMADA => 'Confirmar matrícula',
        self::ESTADO_CANCELADA  => 'Cancelar matrícula',
        self::ESTADO_CULMINADA  => 'Culminar matrícula',
    ];

    protected $table = 'matriculas';

    public const UPDATED_AT = null;

    protected $fillable = [
        'estudiante_id',
        'grado_seccion_id',
        'docente_id',
        'fecha_hora',
        'fecha_hora_fin',
        'estado',
    ];

    protected $casts = [
        'fecha_hora'     => 'datetime',
        'fecha_hora_fin' => 'datetime',
    ];

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function gradoSeccion(): BelongsTo
    {
        return $this->belongsTo(GradoSeccion::class);
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class);
    }

    public function scopeActivas(Builder $query): Builder
    {
        return $query->whereIn('estado', self::ESTADOS_ACTIVOS);
    }

    public function scopeDelDia(Builder $consulta, Carbon|string $fecha): Builder
    {
        return $consulta->whereDate('fecha_hora', Carbon::parse($fecha)->toDateString());
    }

    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if ($usuario->tieneRol('docente')) {
            $consulta->where('docente_id', $usuario->docente?->id ?? 0);
        }
    }

    public function scopeDuplicadaEnAnio(Builder $query, int $estudianteId, int $anio, ?int $ignorarId = null): Builder
    {
        return $query->activas()
            ->where('estudiante_id', $estudianteId)
            ->whereYear('fecha_hora', $anio)
            ->when($ignorarId, fn (Builder $q) => $q->where('id', '!=', $ignorarId));
    }

    public function esEditable(): bool
    {
        return in_array($this->estado, self::ESTADOS_ACTIVOS, true);
    }

    public function transicionesPermitidas(): array
    {
        return match ($this->estado) {
            self::ESTADO_PENDIENTE  => [self::ESTADO_CONFIRMADA, self::ESTADO_CANCELADA],
            self::ESTADO_CONFIRMADA => [self::ESTADO_CANCELADA, self::ESTADO_CULMINADA],
            default                 => [],
        };
    }
}