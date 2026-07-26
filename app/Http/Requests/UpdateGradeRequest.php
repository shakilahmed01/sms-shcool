<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('exams.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $gradeId = $this->route('grade')?->id;

        return [
            'name' => ['required', 'string', 'max:20', Rule::unique('grades', 'name')->ignore($gradeId)],
            'min_mark' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_mark' => ['required', 'numeric', 'min:0', 'max:100', 'gte:min_mark'],
            'remark' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:255'],
        ];
    }
}
