<?php

namespace App\Http\Requests\Enrollment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\EnrollmentStatus;

class CreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_detail_id' => ['required', 'uuid', 'exists:user_details,id'],
            'course_id' => ['required', 'uuid', 'exists:courses,id'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'status' => ['required', Rule::in(EnrollmentStatus::getValues())],
        ];
    }

    public function messages(): array
    {
        return [
            'user_detail_id.required' => 'El ID del estudiante es obligatorio.',
            'user_detail_id.uuid' => 'El ID del estudiante debe ser un UUID válido.',
            'user_detail_id.exists' => 'El estudiante no existe.',

            'course_id.required' => 'El ID del curso es obligatorio.',
            'course_id.uuid' => 'El ID del curso debe ser un UUID válido.',
            'course_id.exists' => 'El curso no existe.',

            'valid_from.date' => 'La fecha de inicio de validez debe ser válida.',
            'valid_until.date' => 'La fecha de fin de validez debe ser válida.',
            'valid_until.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la de inicio.',

            'status.required' => 'El estado de la matrícula es obligatorio.',
            'status.in' => 'El estado de la matrícula no es válido.',
        ];
    }
}
