<?php

namespace App\Http\Requests;

use App\Enums\DayOfWeek;
use App\Enums\TeacherStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTimetableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('timetable.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'day_of_week' => ['required', Rule::enum(DayOfWeek::class)],
            'period_id' => ['required', 'exists:periods,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => [
                'required',
                Rule::exists('teachers', 'id')->where(fn ($q) => $q->where('status', TeacherStatus::Active->value)),
            ],
            'room' => ['nullable', 'string', 'max:50'],
        ];
    }
}
