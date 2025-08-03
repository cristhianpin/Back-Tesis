<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed $id
 */
class ResetPasswordRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta solicitud.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para la solicitud.
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'uuid', 'exists:users,id'],
        ];
    }


    public function messages(): array
    {
        return [
            'id.required' => 'El identificador de la cuenta es obligatorio.',
            'id.uuid' => 'El identificador debe ser un UUID válido.',
            'id.exists' => 'La cuenta de estado de cuenta no existe.',
        ];
    }
}
