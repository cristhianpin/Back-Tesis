<?php

namespace App\Http\Requests\TablePreference;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed $propertiesDetailId
 */
class CreateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'tableName' => [
                'required'
            ],
        ];
    }

    /**
     * Modificar la forma en que se validan los parámetros de la ruta
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'tableName' => $this->route('tableName'),
        ]);
    }

    public function messages(): array
    {
        return [
            'tableName.required' => 'El nombre de la tabla es obligatorio.',
        ];
    }
}
