<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithListFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClassSubjectRequest;
use App\Http\Requests\UpdateClassSubjectRequest;
use App\Models\AcademicSession;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class ClassSubjectController extends Controller implements HasMiddleware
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
        $filters = $this->validatedListFilters($request, [
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
        ]);
        $sessionId = $this->resolveSessionFilter($request, $filters['academic_session_id'] ?? null);

        $classSubjects = ClassSubject::query()
            ->with(['schoolClass', 'subject', 'academicSession'])
            ->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->where('class_id', $id))
            ->when($filters['subject_id'] ?? null, fn ($q, $id) => $q->where('subject_id', $id))
            ->orderByDesc('id')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.class-subjects.index', [
            'classSubjects' => $classSubjects,
            'subjects' => Subject::orderBy('name')->get(),
            'filters' => array_merge($filters, ['academic_session_id' => $sessionId]),
            ...$this->academicFilterOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.class-subjects.create', $this->formOptions());
    }

    public function store(StoreClassSubjectRequest $request): RedirectResponse
    {
        ClassSubject::create($request->validated());

        return redirect()->route('admin.class-subjects.index')->with('success', 'Class subject created.');
    }

    public function edit(ClassSubject $classSubject): View
    {
        return view('admin.class-subjects.edit', ['classSubject' => $classSubject, ...$this->formOptions()]);
    }

    public function update(UpdateClassSubjectRequest $request, ClassSubject $classSubject): RedirectResponse
    {
        $classSubject->update($request->validated());

        return redirect()->route('admin.class-subjects.index')->with('success', 'Class subject updated.');
    }

    public function destroy(ClassSubject $classSubject): RedirectResponse
    {
        try {
            $classSubject->delete();
        } catch (QueryException) {
            return redirect()->route('admin.class-subjects.index')->with('error', 'This class subject is in use and cannot be deleted.');
        }

        return redirect()->route('admin.class-subjects.index')->with('success', 'Class subject deleted.');
    }

    /**
     * @return array{classes: \Illuminate\Support\Collection, subjects: \Illuminate\Support\Collection, sessions: \Illuminate\Support\Collection, currentSession: ?AcademicSession}
     */
    private function formOptions(): array
    {
        return [
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'currentSession' => AcademicSession::current(),
        ];
    }
}
