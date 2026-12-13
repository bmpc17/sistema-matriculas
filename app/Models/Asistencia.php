<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    use HasFactory;

    public const ESTADO_PRESENTE    = 'presente';
    public const ESTADO_TARDANZA    = 'tardanza';
    public const ESTADO_FALTA       = 'falta';
    public const ESTADO_JUSTIFICADA = 'justificada';

    public const ESTADOS = [
        self::ESTADO_PRESENTE,
        self::ESTADO_TARDANZA,
        self::ESTADO_FALTA,
        self::ESTADO_JUSTIFICADA,
    ];

    protected $fillable = [
        'matricula_id',
        'fecha',
        'estado',
        'observacion',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class);
    }
}