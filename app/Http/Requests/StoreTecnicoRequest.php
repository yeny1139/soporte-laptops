<?php

namespace App\Http\Requests;

use App\Models\Tecnico;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTecnicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->rol === 'administrador';
    }

    public function rules(): array
    {
        return [
            'dni'            => ['required', 'digits:8', 'unique:tecnicos,dni'],
            'nombres'        => ['required', 'string', 'max:100'],
            'apellidos'      => ['required', 'string', 'max:100'],
            'especialidad'   => ['required', Rule::in(Tecnico::ESPECIALIDADES)],
            'codigo_tecnico' => ['required', 'string', 'max:20', 'unique:tecnicos,codigo_tecnico'],
            'user_id'        => [
                'nullable',
                'unique:tecnicos,user_id',
                Rule::exists('users', 'id')->where('rol', 'tecnico'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required'              => 'El campo :attribute es obligatorio.',
            'max'                   => 'El campo :attribute admite hasta :max caracteres.',
            'dni.digits'            => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'            => 'Ya existe un técnico con este DNI.',
            'especialidad.in'       => 'Seleccione una especialidad válida de la lista.',
            'codigo_tecnico.unique' => 'Este código de técnico ya está registrado.',
            'user_id.exists'        => 'La cuenta elegida no corresponde al rol técnico.',
            'user_id.unique'        => 'Esa cuenta de usuario ya está vinculada a otro técnico.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni'            => 'DNI',
            'nombres'        => 'nombres',
            'apellidos'      => 'apellidos',
            'especialidad'   => 'especialidad',
            'codigo_tecnico' => 'código de técnico',
            'user_id'        => 'cuenta de usuario',
        ];
    }
}