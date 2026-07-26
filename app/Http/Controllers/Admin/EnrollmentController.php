<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Concerns\InteractsWithListFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class EnrollmentController extends Controller implements HasMiddleware
{
    use InteractsWithListFilters;

    public function __construct(private readonly EnrollmentService $enrollments) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:students.view', only: ['index']),
            new Middleware('permission:students.create', only: ['create', 'store']),
            new Middleware('permission:students.update', only: ['edit', 'update']),
            new Middleware('permission:students.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $this->validatedListFilters($request, [
            'status' => ['nullable', 'in:'.implode(',', array_column(EnrollmentStatus::cases(), 'value'))],
        ]);
        $sessionId = $this->resolveSessionFilter($request, $filters['academic_session_id'] ?? null);

        $enrollments = StudentEnrollment::query()
            ->with(['student', 'academicSession', 'schoolClass', 'section'])
            ->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->where('class_id', $id))
            ->when($filters['section_id'] ?? null, fn ($q, $id) => $q->where('section_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['q'] ?? null, function ($q, $search) {
                $q->whereHas('student', function ($sq) use ($search) {
                    $sq->where('admission_no', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            })
            ->orderBy('class_id')
            ->orderBy('section_id')
            ->orderBy('roll_no')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.enrollments.index', [
            'enrollments' => $enrollments,
            'filters' => array_merge($filters, ['academic_session_id' => $sessionId]),
            'statuses' => EnrollmentStatus::cases(),
            ...$this->academicFilterOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.enrollments.create', $this->formOptions());
    }

    public function store(StoreEnrollmentRequest $request): RedirectResponse
    {
        $this->enrollments->create($request->validated());

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment created.');
    }

    public function edit(StudentEnrollment $enrollment): View
    {
        return view('admin.enrollments.edit', [
            'enrollment' => $enrollment->load(['student', 'academicSession', 'schoolClass', 'section']),
            ...$this->formOptions(),
        ]);
    }

    public function update(UpdateEnrollmentRequest $request, StudentEnrollment $enrollment): RedirectResponse
    {
        $this->enrollments->update($enrollment, $request->validated());

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment updated.');
    }

    public function destroy(StudentEnrollment $enrollment): RedirectResponse
    {
        $this->enrollments->delete($enrollment);

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment deleted.');
    }

    /**
     * @return array{
     *     students: \Illuminate\Support\Collection,
     *     sessions: \Illuminate\Support\Collection,
     *     classes: \Illuminate\Support\Collection,
     *     sections: \Illuminate\Support\Collection,
     *     statuses: list<EnrollmentStatus>,
     *     currentSession: ?AcademicSession
     * }
     */
    private function formOptions(): array
    {
        return [
            'students' => Student::orderBy('admission_no')->get(),
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'sections' => Section::orderBy('name')->get(),
            'statuses' => EnrollmentStatus::cases(),
            'currentSession' => AcademicSession::current(),
        ];
    }
}
