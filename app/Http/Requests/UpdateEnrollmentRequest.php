<?php

namespace App\Http\Requests;

use App\Enums\EnrollmentStatus;
use App\Models\ClassSection;
use App\Models\StudentEnrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('enrollment'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var StudentEnrollment $enrollment */
        $enrollment = $this->route('enrollment');

        return [
            'student_id' => [
                'required',
                'exists:students,id',
                Rule::unique('student_enrollments', 'student_id')
                    ->where('academic_session_id', $this->input('academic_session_id'))
                    ->ignore($enrollment),
            ],
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'roll_no' => [
                'required',
                'string',
                'max:50',
                Rule::unique('student_enrollments', 'roll_no')
                    ->where('academic_session_id', $this->input('academic_session_id'))
                    ->where('class_id', $this->input('class_id'))
                    ->where('section_id', $this->input('section_id'))
                    ->ignore($enrollment),
            ],
            'status' => ['required', Rule::enum(EnrollmentStatus::class)],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $exists = ClassSection::query()
                ->where('academic_session_id', $this->input('academic_session_id'))
                ->where('class_id', $this->input('class_id'))
                ->where('section_id', $this->input('section_id'))
                ->exists();

            if (! $exists) {
                $validator->errors()->add(
                    'class_id',
                    'The selected class and section are not available for this academic session.'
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
            'student_id.unique' => 'This student is already enrolled in the selected academic session.',
            'roll_no.unique' => 'This roll number is already used in the selected class and section for this session.',
        ];
    }
}
