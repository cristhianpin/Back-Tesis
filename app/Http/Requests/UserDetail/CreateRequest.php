<?php

namespace App\Http\Requests\UserDetail;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'roleName' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'regex:/^[0-9]{9,10}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'firstName.required' => 'El nombre es obligatorio.',
            'firstName.string' => 'El nombre debe ser una cadena de texto.',
            'firstName.max' => 'El nombre no puede exceder los 255 caracteres.',

            'lastName.required' => 'El apellido es obligatorio.',
            'lastName.string' => 'El apellido debe ser una cadena de texto.',
            'lastName.max' => 'El apellido no puede exceder los 255 caracteres.',

            'roleName.required' => 'El rol es obligatorio.',
            'roleName.string' => 'El rol debe ser una cadena de texto.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico no tiene un formato válido.',
            'email.max' => 'El correo electrónico no puede exceder los 255 caracteres.',
            'email.unique' => 'El correo electrónico ya está registrado.',


            'phone.regex' => 'El número de teléfono debe tener entre 9 y 10 dígitos numéricos.',
        ];
    }
}
