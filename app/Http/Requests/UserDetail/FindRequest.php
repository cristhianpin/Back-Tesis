<?php

namespace App\Http\Requests\UserDetail;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed $id
 */
class FindRequest extends FormRequest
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
            'id' => [
                'required',
                'uuid',
                'exists:user_details,id'
            ],
        ];
    }

    /**
     * Modificar la forma en que se validan los parámetros de la ruta
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }

    public function messages(): array
    {
        return [
            'id.required' => 'El ID es obligatorio.',
            'id.uuid' => 'El ID debe ser un UUID válido.',
            'id.exists' => 'El ID proporcionado no existe en la base de datos.',
        ];
    }
}
