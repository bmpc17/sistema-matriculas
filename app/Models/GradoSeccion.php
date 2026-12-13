<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradoSeccion extends Model
{
    use HasFactory;

    protected $table = 'grados_secciones';

    protected $fillable = [
        'docente_id',
        'codigo_aula',
        'grado',
        'seccion',
        'turno',
        'vacantes_disponibles',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'vacantes_disponibles' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }

    public function vacantesDisponibles(?int $ignorarMatriculaId = null): int
    {
        $ocupadas = $this->matriculas()
            ->activas()
            ->when($ignorarMatriculaId, fn ($q) => $q->where('id', '!=', $ignorarMatriculaId))
            ->count();

        return max(0, (int) $this->vacantes_disponibles - $ocupadas);
    }
}