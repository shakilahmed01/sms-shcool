<?php

namespace App\Http\Requests;

use App\Enums\NoticeAudience;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNoticeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('notices.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'audience' => ['required', Rule::enum(NoticeAudience::class)],
            'published_at' => ['nullable', 'date'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::in(['teacher', 'student', 'parent', 'accountant', 'admin'])],
            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => ['integer', 'exists:classes,id'],
            'publish_now' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->boolean('publish_now') && ! $this->filled('published_at')) {
            $this->merge(['published_at' => now()->toDateTimeString()]);
        }
    }
}
