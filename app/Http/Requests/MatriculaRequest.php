<?php

namespace App\Http\Requests;

use App\Models\GradoSeccion;
use App\Models\Matricula;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class MatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estudiante_id'    => ['required', 'exists:estudiantes,id'],
            'grado_seccion_id' => ['required', 'exists:grados_secciones,id'],
            'docente_id'       => [
                'required',
                Rule::exists('docentes', 'id')->where('activo', true),
            ],
            'fecha_hora'       => ['required', 'date', 'after_or_equal:today'],
            'observaciones'    => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'estudiante_id.required'         => 'Selecciona un estudiante.',
            'estudiante_id.exists'           => 'El estudiante seleccionado no existe.',
            'grado_seccion_id.required'      => 'Selecciona el grado y sección.',
            'grado_seccion_id.exists'        => 'El grado y sección seleccionados no existen.',
            'docente_id.required'            => 'Selecciona un docente tutor.',
            'docente_id.exists'              => 'El docente no existe o está inactivo y no puede recibir matrículas.',
            'fecha_hora.required'            => 'Elige la fecha y hora de matrícula.',
            'fecha_hora.date'                => 'La fecha y hora no tienen un formato válido.',
            'fecha_hora.after_or_equal'      => 'La fecha de matrícula no puede ser anterior a hoy.',
            'observaciones.max'              => 'Las observaciones no pueden pasar de 255 caracteres.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return; // primero deben pasar las reglas básicas
            }

            $actual = $this->route('matricula'); // null al registrar, la matrícula al editar
            $anio = Carbon::parse($this->input('fecha_hora'))->year;

            // 1. Validar que el estudiante no tenga otra matrícula activa en el mismo año lectivo (RN02)
            $yaMatriculado = Matricula::query()
                ->duplicadaEnAnio(
                    (int) $this->input('estudiante_id'),
                    $anio,
                    $actual?->getKey()
                )
                ->exists();

            if ($yaMatriculado) {
                $validator->errors()->add(
                    'estudiante_id',
                    'El estudiante ya tiene una matrícula activa en este año lectivo.'
                );
            }

            // 2. Validar vacantes disponibles en el grado y sección (RN02)
            $seccion = GradoSeccion::find($this->input('grado_seccion_id'));
            $cambiaDeSeccion = ! $actual || (int) $actual->grado_seccion_id !== (int) $seccion?->id;

            if ($seccion && $cambiaDeSeccion && $seccion->vacantesDisponibles($actual?->getKey()) <= 0) {
                $validator->errors()->add(
                    'grado_seccion_id',
                    'El grado y sección seleccionados ya no cuentan con vacantes disponibles.'
                );
            }
        });
    }
}