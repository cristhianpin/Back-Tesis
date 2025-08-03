<?php

namespace App\Http\Requests\Pdf;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed $propertiesDetailId
 */
class PdfRequest extends FormRequest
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
            'propertiesDetailId' => [
                'required',
                'uuid',
                'exists:property_details,id'
            ],
        ];
    }

    /**
     * Modificar la forma en que se validan los parámetros de la ruta
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'propertiesDetailId' => $this->route('propertiesDetailId'),
        ]);
    }

    public function messages(): array
    {
        return [
            'propertiesDetailId.required' => 'El ID es obligatorio.',
            'propertiesDetailId.uuid' => 'El ID debe ser un UUID válido.',
            'propertiesDetailId.exists' => 'El ID proporcionado no existe en la base de datos.',
        ];
    }
}
