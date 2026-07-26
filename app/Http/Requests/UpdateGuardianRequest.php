<?php

namespace App\Http\Requests;

use App\Enums\ParentRelation;
use App\Models\Guardian;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateGuardianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('parent'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Guardian $guardian */
        $guardian = $this->route('parent');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($guardian->user_id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'phone' => ['nullable', 'string', 'max:30'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
            'relations' => ['nullable', 'array'],
            'relations.*' => ['string', Rule::enum(ParentRelation::class)],
            'relation' => ['nullable', Rule::enum(ParentRelation::class)],
        ];
    }
}
