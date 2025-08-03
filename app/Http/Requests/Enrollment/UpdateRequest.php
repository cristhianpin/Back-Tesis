<?php

namespace App\Http\Requests\Enrollment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\EnrollmentStatus;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['required', 'uuid', 'exists:enrollments,id'],
            'user_detail_id' => ['required', 'uuid', 'exists:user_details,id'],
            'course_id' => ['required', 'uuid', 'exists:courses,id'],
            'status' => ['required', Rule::in(EnrollmentStatus::getValues())],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'El identificador de la matrícula es obligatorio.',
            'id.uuid' => 'El identificador debe ser un UUID válido.',
            'id.exists' => 'La matrícula no existe en el sistema.',

            'user_detail_id.required' => 'El ID del estudiante es obligatorio.',
            'user_detail_id.uuid' => 'El ID del estudiante debe ser un UUID válido.',
            'user_detail_id.exists' => 'El estudiante no existe.',

            'course_id.required' => 'El ID del curso es obligatorio.',
            'course_id.uuid' => 'El ID del curso debe ser un UUID válido.',
            'course_id.exists' => 'El curso no existe.',

            'status.required' => 'El estado de la matrícula es obligatorio.',
            'status.in' => 'El estado de la matrícula no es válido.',
        ];
    }
}
