<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFeeTypeRequest extends FormRequest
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
        $feeTypeId = $this->route('fee_type')?->id;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('fee_types', 'name')->ignore($feeTypeId)],
            'description' => ['nullable', 'string', 'max:255'],
            'is_recurring' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_recurring' => $this->boolean('is_recurring'),
        ]);
    }
}
