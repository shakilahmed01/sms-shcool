<?php

namespace App\Http\Requests;

use App\Models\ClassSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ApproveAdmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('approve', $this->route('admission'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $admission = $this->route('admission');

        return [
            'section_id' => ['required', 'exists:sections,id'],
            'roll_no' => [
                'required',
                'string',
                'max:50',
                Rule::unique('student_enrollments', 'roll_no')
                    ->where('academic_session_id', $admission->academic_session_id)
                    ->where('class_id', $admission->applied_class_id)
                    ->where('section_id', $this->input('section_id')),
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $admission = $this->route('admission');

            $exists = ClassSection::query()
                ->where('academic_session_id', $admission->academic_session_id)
                ->where('class_id', $admission->applied_class_id)
                ->where('section_id', $this->input('section_id'))
                ->exists();

            if (! $exists) {
                $validator->errors()->add(
                    'section_id',
                    'The selected section is not available for the applied class in this academic session.'
                );
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'roll_no.unique' => 'This roll number is already used in the selected class and section for this session.',
        ];
    }
}
