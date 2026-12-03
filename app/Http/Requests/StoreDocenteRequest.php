<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Docente;
use Illuminate\Validation\Rule;

class StoreDocenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Los permisos por rol llegan en la Guía 05
    }

    public function rules(): array
    {
        return [
            'dni'          => ['required', 'digits:8', 'unique:docentes,dni'],
            'nombres'      => ['required', 'string', 'max:80'],
            'apellidos'    => ['required', 'string', 'max:80'],
            'especialidad' => ['required', Rule::in(Docente::ESPECIALIDADES)],
            'codigo_plaza' => ['required', 'digits_between:4,6', 'unique:docentes,codigo_plaza'],
            'user_id'      => ['nullable', 'unique:docentes,user_id',
                               Rule::exists('users', 'id')->where('rol', 'docente')],
        ];
    }

    public function messages(): array
    {
        return [
            'required'                    => 'El campo :attribute es obligatorio.',
            'max'                         => 'El campo :attribute admite hasta :max caracteres.',
            'dni.digits'                  => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'                  => 'Ya existe un docente con este DNI.',
            'especialidad.in'             => 'Seleccione una especialidad de la lista.',
            'codigo_plaza.digits_between' => 'El código de plaza debe tener de 4 a 6 dígitos.',
            'codigo_plaza.unique'         => 'Este código de plaza ya está registrado.',
            'user_id.exists'              => 'La cuenta elegida no tiene rol de docente.',
            'user_id.unique'              => 'Esa cuenta ya está vinculada a otro docente.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni'          => 'DNI',
            'codigo_plaza' => 'código de plaza',
            'user_id'      => 'cuenta de usuario',
        ];
    }
}
