<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dni'       => ['required', 'digits:8', 'unique:clientes,dni'],
            'nombres'   => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono'  => ['required', 'digits:9', 'starts_with:9'],
            'email'     => ['nullable', 'email', 'max:120'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'             => 'El campo :attribute es obligatorio.',
            'max'                  => 'El campo :attribute admite hasta :max caracteres.',
            'dni.digits'           => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'           => 'Ya existe un cliente con este DNI.',
            'telefono.digits'      => 'El celular debe tener 9 dígitos.',
            'telefono.starts_with' => 'El celular debe empezar con 9.',
            'email.email'          => 'Ingrese un correo electrónico válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni'       => 'DNI',
            'nombres'   => 'nombres',
            'apellidos' => 'apellidos',
            'telefono'  => 'celular',
            'email'     => 'correo electrónico',
            'direccion' => 'dirección',
        ];
    }
}