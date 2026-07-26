<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithListFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClassSectionRequest;
use App\Http\Requests\UpdateClassSectionRequest;
use App\Models\AcademicSession;
use App\Models\ClassSection;
use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class ClassSectionController extends Controller implements HasMiddleware
{
    use InteractsWithListFilters;

    public static function middleware(): array
    {
        return [
            new Middleware('permission:academic.view', only: ['index']),
            new Middleware('permission:academic.create', only: ['create', 'store']),
            new Middleware('permission:academic.update', only: ['edit', 'update']),
            new Middleware('permission:academic.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $this->validatedListFilters($request);
        $sessionId = $this->resolveSessionFilter($request, $filters['academic_session_id'] ?? null);

        $classSections = ClassSection::query()
            ->with(['schoolClass', 'section', 'academicSession'])
            ->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->where('class_id', $id))
            ->when($filters['section_id'] ?? null, fn ($q, $id) => $q->where('section_id', $id))
            ->orderByDesc('id')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.class-sections.index', [
            'classSections' => $classSections,
            'filters' => array_merge($filters, ['academic_session_id' => $sessionId]),
            ...$this->academicFilterOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.class-sections.create', $this->formOptions());
    }

    public function store(StoreClassSectionRequest $request): RedirectResponse
    {
        ClassSection::create($request->validated());

        return redirect()->route('admin.class-sections.index')->with('success', 'Class section created.');
    }

    public function edit(ClassSection $classSection): View
    {
        return view('admin.class-sections.edit', ['classSection' => $classSection, ...$this->formOptions()]);
    }

    public function update(UpdateClassSectionRequest $request, ClassSection $classSection): RedirectResponse
    {
        $classSection->update($request->validated());

        return redirect()->route('admin.class-sections.index')->with('success', 'Class section updated.');
    }

    public function destroy(ClassSection $classSection): RedirectResponse
    {
        try {
            $classSection->delete();
        } catch (QueryException) {
            return redirect()->route('admin.class-sections.index')->with('error', 'This class section is in use and cannot be deleted.');
        }

        return redirect()->route('admin.class-sections.index')->with('success', 'Class section deleted.');
    }

    /**
     * @return array{classes: \Illuminate\Support\Collection, sections: \Illuminate\Support\Collection, sessions: \Illuminate\Support\Collection, currentSession: ?AcademicSession}
     */
    private function formOptions(): array
    {
        return [
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'sections' => Section::orderBy('name')->get(),
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'currentSession' => AcademicSession::current(),
        ];
    }
}
