<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'grado_seccion_id' => ['required', 'exists:grado_seccions,id'],
            'docente_id'       => [
                'required',
                Rule::exists('docentes', 'id')->where('activo', true),
            ],
            'anio_lectivo'     => ['required', 'integer', 'min:2024', 'max:2030'],
            'fecha_matricula'  => ['required', 'date', 'after_or_equal:today'],
            'observaciones'    => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'estudiante_id.required'        => 'Selecciona un estudiante.',
            'estudiante_id.exists'          => 'El estudiante seleccionado no existe.',
            'grado_seccion_id.required'     => 'Selecciona el grado y sección.',
            'grado_seccion_id.exists'       => 'El grado y sección seleccionados no existen.',
            'docente_id.required'           => 'Selecciona un docente tutor.',
            'docente_id.exists'             => 'El docente no existe o está inactivo y no puede recibir matrículas.',
            'anio_lectivo.required'         => 'Indica el año lectivo.',
            'anio_lectivo.integer'          => 'El año lectivo debe ser un número entero.',
            'fecha_matricula.required'      => 'Elige la fecha de matrícula.',
            'fecha_matricula.date'          => 'La fecha no tiene un formato válido.',
            'fecha_matricula.after_or_equal'=> 'La fecha de matrícula no puede ser anterior a hoy.',
            'observaciones.max'             => 'Las observaciones no pueden pasar de 255 caracteres.',
        ];
    }
}