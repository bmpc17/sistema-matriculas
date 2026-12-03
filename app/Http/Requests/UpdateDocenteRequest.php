<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateDocenteRequest extends StoreDocenteRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();
        $id = $this->route('docente');

        $reglas['dni'] = [
            'required',
            'digits:8',
            Rule::unique('docentes', 'dni')->ignore($id),
        ];

        $reglas['codigo_plaza'] = [
            'required',
            'digits_between:4,6',
            Rule::unique('docentes', 'codigo_plaza')->ignore($id),
        ];

        $reglas['user_id'] = [
            'nullable',
            Rule::unique('docentes', 'user_id')->ignore($id),
            Rule::exists('users', 'id')->where('rol', 'docente'),
        ];

        return $reglas;
    }
}