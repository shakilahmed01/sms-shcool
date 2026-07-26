<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePeriodRequest extends FormRequest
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
        $periodId = $this->route('period')?->id;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('periods', 'name')->ignore($periodId)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:255'],
        ];
    }
}
