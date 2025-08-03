<?php

namespace App\Http\Requests\Course;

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
            'id' => ['required', 'uuid', 'exists:courses,id'],

            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'total_seats' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'isEnabled' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'El identificador del curso es obligatorio.',
            'id.uuid' => 'El identificador debe ser un UUID válido.',
            'id.exists' => 'El curso no existe en la base de datos.',

            'name.required' => 'El nombre del curso es obligatorio.',
            'name.string' => 'El nombre debe ser texto.',
            'name.max' => 'El nombre no debe superar los 255 caracteres.',

            'description.required' => 'La descripción es obligatoria.',
            'description.string' => 'La descripción debe ser texto.',

            'total_seats.required' => 'Debe especificar los cupos totales.',
            'total_seats.integer' => 'Los cupos deben ser un número entero.',
            'total_seats.min' => 'Debe haber al menos 1 cupo disponible.',

            'start_date.required' => 'La fecha de inicio es obligatoria.',
            'start_date.date' => 'La fecha de inicio debe ser válida.',

            'end_date.required' => 'La fecha de fin es obligatoria.',
            'end_date.date' => 'La fecha de fin debe ser válida.',
            'end_date.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la de inicio.',

            'isEnabled.boolean' => 'El campo "habilitado" debe ser verdadero o falso.',
        ];
    }
}
