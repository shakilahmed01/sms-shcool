<?php

namespace App\Http\Controllers\Concerns;

use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Http\Request;

trait InteractsWithListFilters
{
    protected function listPerPage(): int
    {
        return 20;
    }

    /**
     * @return array{
     *     sessions: \Illuminate\Database\Eloquent\Collection<int, AcademicSession>,
     *     classes: \Illuminate\Database\Eloquent\Collection<int, SchoolClass>,
     *     sections: \Illuminate\Database\Eloquent\Collection<int, Section>,
     *     currentSession: ?AcademicSession
     * }
     */
    protected function academicFilterOptions(): array
    {
        return [
            'sessions' => AcademicSession::query()->orderByDesc('start_date')->get(),
            'classes' => SchoolClass::query()->orderBy('numeric_order')->get(),
            'sections' => Section::query()->orderBy('name')->get(),
            'currentSession' => AcademicSession::current(),
        ];
    }

    /**
     * Prefer submitted session (including empty = all). Default to current when filters were not submitted.
     */
    protected function resolveSessionFilter(Request $request, mixed $validatedSessionId = null): ?int
    {
        if ($request->has('academic_session_id')) {
            return $validatedSessionId !== null && $validatedSessionId !== ''
                ? (int) $validatedSessionId
                : null;
        }

        return AcademicSession::current()?->id;
    }

    /**
     * @param  array<string, mixed>  $rules
     * @return array<string, mixed>
     */
    protected function validatedListFilters(Request $request, array $rules = []): array
    {
        return $request->validate(array_merge([
            'q' => ['nullable', 'string', 'max:100'],
            'academic_session_id' => ['nullable', 'integer', 'exists:academic_sessions,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'status' => ['nullable', 'string', 'max:50'],
        ], $rules));
    }
}
