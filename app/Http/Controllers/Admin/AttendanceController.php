<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\MarkAttendanceRequest;
use App\Models\AcademicSession;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\StudentEnrollment;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller implements HasMiddleware
{
    public function __construct(private readonly AttendanceService $attendance) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:attendance.view|attendance.report', only: ['index']),
            new Middleware('permission:attendance.mark', only: ['create', 'store', 'destroy']),
            new Middleware('permission:attendance.report', only: ['daily', 'monthly', 'student']),
        ];
    }

    public function index(Request $request): View
    {
        $date = $request->string('date')->toString() ?: now()->toDateString();

        $records = Attendance::query()
            ->with(['enrollment.student', 'enrollment.schoolClass', 'enrollment.section', 'marker'])
            ->whereDate('date', $date)
            ->latest('id')
            ->limit(200)
            ->get();

        return view('admin.attendance.index', [
            'records' => $records,
            'date' => $date,
            'statuses' => AttendanceStatus::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $filters = [
            'date' => $request->input('date', now()->toDateString()),
            'academic_session_id' => $request->integer('academic_session_id') ?: AcademicSession::current()?->id,
            'class_id' => $request->integer('class_id') ?: null,
            'section_id' => $request->integer('section_id') ?: null,
        ];

        $enrollments = collect();
        $existing = collect();

        if ($filters['academic_session_id'] && $filters['class_id'] && $filters['section_id']) {
            $enrollments = StudentEnrollment::query()
                ->with('student')
                ->where('academic_session_id', $filters['academic_session_id'])
                ->where('class_id', $filters['class_id'])
                ->where('section_id', $filters['section_id'])
                ->where('status', EnrollmentStatus::Active)
                ->orderBy('roll_no')
                ->get();

            $existing = Attendance::query()
                ->whereDate('date', $filters['date'])
                ->whereIn('enrollment_id', $enrollments->pluck('id'))
                ->get()
                ->keyBy('enrollment_id');
        }

        return view('admin.attendance.create', [
            ...$this->formOptions(),
            'filters' => $filters,
            'enrollments' => $enrollments,
            'existing' => $existing,
            'statuses' => AttendanceStatus::cases(),
        ]);
    }

    public function store(MarkAttendanceRequest $request): RedirectResponse
    {
        $this->attendance->markForClass($request->validated(), $request->user());

        return redirect()
            ->route('admin.attendance.create', [
                'date' => $request->validated('date'),
                'academic_session_id' => $request->validated('academic_session_id'),
                'class_id' => $request->validated('class_id'),
                'section_id' => $request->validated('section_id'),
            ])
            ->with('success', 'Attendance saved.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        Gate::authorize('delete', $attendance);

        $date = $attendance->date->toDateString();
        $this->attendance->delete($attendance);

        return redirect()
            ->route('admin.attendance.index', ['date' => $date])
            ->with('success', 'Attendance record deleted.');
    }

    public function daily(Request $request): View
    {
        Gate::authorize('report', Attendance::class);

        $filters = $request->validate([
            'date' => ['nullable', 'date'],
            'academic_session_id' => ['nullable', 'exists:academic_sessions,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'section_id' => ['nullable', 'exists:sections,id'],
        ]);

        $filters['date'] = $filters['date'] ?? now()->toDateString();

        $report = $this->attendance->dailyReport(
            $filters['date'],
            isset($filters['academic_session_id']) ? (int) $filters['academic_session_id'] : null,
            isset($filters['class_id']) ? (int) $filters['class_id'] : null,
            isset($filters['section_id']) ? (int) $filters['section_id'] : null,
        );

        return view('admin.attendance.reports.daily', [
            ...$this->formOptions(),
            'filters' => $filters,
            'report' => $report,
            'statuses' => AttendanceStatus::cases(),
        ]);
    }

    public function monthly(Request $request): View
    {
        Gate::authorize('report', Attendance::class);

        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'academic_session_id' => ['nullable', 'exists:academic_sessions,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'section_id' => ['nullable', 'exists:sections,id'],
        ]);

        $filters['month'] = $filters['month'] ?? now()->format('Y-m');
        $filters['academic_session_id'] = $filters['academic_session_id'] ?? AcademicSession::current()?->id;

        $report = null;
        if (! empty($filters['academic_session_id']) && ! empty($filters['class_id']) && ! empty($filters['section_id'])) {
            $report = $this->attendance->monthlyReport(
                $filters['month'],
                (int) $filters['academic_session_id'],
                (int) $filters['class_id'],
                (int) $filters['section_id'],
            );
        }

        return view('admin.attendance.reports.monthly', [
            ...$this->formOptions(),
            'filters' => $filters,
            'report' => $report,
            'statuses' => AttendanceStatus::cases(),
        ]);
    }

    public function student(Request $request): View
    {
        Gate::authorize('report', Attendance::class);

        $filters = $request->validate([
            'enrollment_id' => ['nullable', 'exists:student_enrollments,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', Rule::when($request->filled('from'), ['after_or_equal:from'])],
        ]);

        $report = null;
        if (! empty($filters['enrollment_id'])) {
            $report = $this->attendance->studentReport(
                (int) $filters['enrollment_id'],
                $filters['from'] ?? null,
                $filters['to'] ?? null,
            );
        }

        return view('admin.attendance.reports.student', [
            'enrollments' => StudentEnrollment::with(['student', 'schoolClass', 'section', 'academicSession'])
                ->where('status', EnrollmentStatus::Active)
                ->orderByDesc('id')
                ->limit(500)
                ->get(),
            'filters' => $filters,
            'report' => $report,
            'statuses' => AttendanceStatus::cases(),
        ]);
    }

    /**
     * @return array{
     *     sessions: \Illuminate\Support\Collection,
     *     classes: \Illuminate\Support\Collection,
     *     sections: \Illuminate\Support\Collection,
     *     currentSession: ?AcademicSession
     * }
     */
    private function formOptions(): array
    {
        return [
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'sections' => Section::orderBy('name')->get(),
            'currentSession' => AcademicSession::current(),
        ];
    }
}
