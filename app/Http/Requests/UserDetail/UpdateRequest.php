<?php

namespace App\Http\Requests\UserDetail;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['required', 'uuid', 'exists:user_details,id'],
            'email' => ['required', 'email', 'max:255'],
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'roleName' => ['required', 'string'],
            'isEnabled' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'El identificador de la cuenta es obligatorio.',
            'id.uuid' => 'El identificador debe ser un UUID válido.',
            'id.exists' => 'La cuenta de estado de cuenta no existe.',

            'firstName.required' => 'El nombre es obligatorio.',
            'firstName.string' => 'El nombre debe ser una cadena de texto.',
            'firstName.max' => 'El nombre no puede exceder los 255 caracteres.',

            'lastName.required' => 'El apellido es obligatorio.',
            'lastName.string' => 'El apellido debe ser una cadena de texto.',
            'lastName.max' => 'El apellido no puede exceder los 255 caracteres.',

            'roleName.required' => 'El rol es obligatorio.',
            'roleName.unique' => 'El rol debe ser una cadena de texto.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico no tiene un formato válido.',
            'email.max' => 'El correo electrónico no puede exceder los 255 caracteres.',

            'is_enabled.boolean' => 'El campo "is_enabled" debe ser true o false.',
        ];
    }
}
