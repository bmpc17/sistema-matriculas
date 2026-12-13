<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Calificacion extends Model
{
    use HasFactory;

    protected $table = 'calificaciones';

    protected $fillable = [
        'matricula_id',
        'trimestre_1',
        'trimestre_2',
        'trimestre_3',
        'observacion',
    ];

    protected $casts = [
        'trimestre_1' => 'decimal:2',
        'trimestre_2' => 'decimal:2',
        'trimestre_3' => 'decimal:2',
    ];

    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class);
    }

    public function getPromedioAttribute(): ?float
    {
        $notas = collect([
            $this->trimestre_1,
            $this->trimestre_2,
            $this->trimestre_3,
        ])->filter(fn ($n) => ! is_null($n))->map(fn ($n) => (float) $n);

        if ($notas->isEmpty()) {
            return null;
        }

        return round($notas->avg(), 2);
    }

    public function getEstadoFinalAttribute(): string
    {
        $promedio = $this->promedio;

        if (is_null($promedio)) {
            return 'Pendiente';
        }

        return $promedio >= 11 ? 'Aprobado' : 'Desaprobado';
    }
}