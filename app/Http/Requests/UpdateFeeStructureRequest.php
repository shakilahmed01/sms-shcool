<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFeeStructureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('fees.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $structureId = $this->route('fee_structure')?->id;

        return [
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'fee_type_id' => [
                'required',
                'exists:fee_types,id',
                Rule::unique('fee_structures', 'fee_type_id')
                    ->ignore($structureId)
                    ->where(fn ($q) => $q
                        ->where('academic_session_id', $this->input('academic_session_id'))
                        ->where('class_id', $this->input('class_id'))),
            ],
            'amount' => ['required', 'numeric', 'gt:0'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:28'],
        ];
    }
}
