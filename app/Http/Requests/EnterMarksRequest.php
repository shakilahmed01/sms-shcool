<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnterMarksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('results.enter');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'records' => ['required', 'array', 'min:1'],
            'records.*.enrollment_id' => ['required', 'integer', 'distinct', 'exists:student_enrollments,id'],
            'records.*.marks_obtained' => ['required', 'numeric', 'min:0'],
            'records.*.remarks' => ['nullable', 'string', 'max:255'],
        ];
    }
}
