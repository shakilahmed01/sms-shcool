<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClassSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('academic.update');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'class_id' => [
                'required', 'exists:classes,id',
                Rule::unique('class_subjects', 'class_id')
                    ->where('subject_id', $this->input('subject_id'))
                    ->where('academic_session_id', $this->input('academic_session_id'))
                    ->ignore($this->route('class_subject')),
            ],
            'subject_id' => ['required', 'exists:subjects,id'],
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'full_marks' => ['required', 'integer', 'min:1', 'max:1000'],
            'pass_marks' => ['required', 'integer', 'min:0', 'lte:full_marks'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'class_id.unique' => 'This subject is already assigned to the class for the selected session.',
        ];
    }
}
