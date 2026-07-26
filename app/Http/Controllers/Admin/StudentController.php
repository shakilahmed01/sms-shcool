<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Services\StudentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class StudentController extends Controller implements HasMiddleware
{
    public function __construct(private readonly StudentService $students) {}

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
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'academic_session_id' => ['nullable', 'integer', 'exists:academic_sessions,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'status' => ['nullable', 'in:'.implode(',', array_column(StudentStatus::cases(), 'value'))],
        ]);

        $currentSession = AcademicSession::query()->where('is_current', true)->first();
        $sessionId = $request->has('academic_session_id')
            ? (isset($filters['academic_session_id']) ? (int) $filters['academic_session_id'] : null)
            : $currentSession?->id;

        $students = Student::query()
            ->with([
                'user',
                'enrollments' => function ($q) use ($sessionId) {
                    $q->with(['schoolClass', 'section'])
                        ->when($sessionId, fn ($qq) => $qq->where('academic_session_id', $sessionId))
                        ->where('status', EnrollmentStatus::Active);
                },
            ])
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['q'] ?? null, function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('admission_no', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            })
            ->when(
                $sessionId || ($filters['class_id'] ?? null) || ($filters['section_id'] ?? null),
                function ($q) use ($sessionId, $filters) {
                    $q->whereHas('enrollments', function ($eq) use ($sessionId, $filters) {
                        $eq->where('status', EnrollmentStatus::Active);
                        if ($sessionId) {
                            $eq->where('academic_session_id', $sessionId);
                        }
                        if (! empty($filters['class_id'])) {
                            $eq->where('class_id', (int) $filters['class_id']);
                        }
                        if (! empty($filters['section_id'])) {
                            $eq->where('section_id', (int) $filters['section_id']);
                        }
                    });
                }
            )
            ->orderBy('admission_no')
            ->paginate(20)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'filters' => array_merge($filters, ['academic_session_id' => $sessionId]),
            'sessions' => AcademicSession::query()->orderByDesc('start_date')->get(),
            'classes' => SchoolClass::query()->orderBy('numeric_order')->get(),
            'sections' => Section::query()->orderBy('name')->get(),
            'statuses' => StudentStatus::cases(),
            'currentSession' => $currentSession,
        ]);
    }

    public function create(): View
    {
        return view('admin.students.create', [
            'statuses' => StudentStatus::cases(),
            'genders' => Gender::cases(),
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->students->create($request->validated());

        return redirect()->route('admin.students.index')->with('success', 'Student created.');
    }

    public function edit(Student $student): View
    {
        return view('admin.students.edit', [
            'student' => $student->load('user'),
            'statuses' => StudentStatus::cases(),
            'genders' => Gender::cases(),
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->students->update($student, $request->validated());

        return redirect()->route('admin.students.index')->with('success', 'Student updated.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->students->delete($student);

        return redirect()->route('admin.students.index')->with('success', 'Student deleted.');
    }
}
