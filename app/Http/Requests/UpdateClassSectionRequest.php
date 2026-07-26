<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClassSectionRequest extends FormRequest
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
                Rule::unique('class_sections', 'class_id')
                    ->where('section_id', $this->input('section_id'))
                    ->where('academic_session_id', $this->input('academic_session_id'))
                    ->ignore($this->route('class_section')),
            ],
            'section_id' => ['required', 'exists:sections,id'],
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'class_id.unique' => 'This class and section is already set up for the selected session.',
        ];
    }
}
