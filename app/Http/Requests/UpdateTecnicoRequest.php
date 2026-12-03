<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateTecnicoRequest extends StoreTecnicoRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();
        $id = $this->route('tecnico');

        $reglas['dni'] = [
            'required',
            'digits:8',
            Rule::unique('tecnicos', 'dni')->ignore($id),
        ];

        $reglas['codigo_tecnico'] = [
            'required',
            'string',
            'max:20',
            Rule::unique('tecnicos', 'codigo_tecnico')->ignore($id),
        ];

        $reglas['user_id'] = [
            'nullable',
            Rule::unique('tecnicos', 'user_id')->ignore($id),
            Rule::exists('users', 'id')->where('rol', 'tecnico'),
        ];

        return $reglas;
    }
}