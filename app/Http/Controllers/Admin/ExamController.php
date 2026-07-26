<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ExamStatus;
use App\Http\Controllers\Concerns\InteractsWithListFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamRequest;
use App\Http\Requests\UpdateExamRequest;
use App\Models\AcademicSession;
use App\Models\Exam;
use App\Services\ExamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class ExamController extends Controller implements HasMiddleware
{
    use InteractsWithListFilters;

    public function __construct(private readonly ExamService $exams) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:exams.view|exams.manage', only: ['index', 'show']),
            new Middleware('permission:exams.manage', only: ['create', 'store', 'edit', 'update', 'destroy', 'activate']),
            new Middleware('permission:results.publish', only: ['publish', 'unpublish']),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $this->validatedListFilters($request, [
            'status' => ['nullable', 'in:'.implode(',', array_column(ExamStatus::cases(), 'value'))],
        ]);
        $sessionId = $this->resolveSessionFilter($request, $filters['academic_session_id'] ?? null);

        $exams = Exam::query()
            ->with('academicSession')
            ->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['q'] ?? null, fn ($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->orderByDesc('start_date')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.exams.index', [
            'exams' => $exams,
            'statuses' => ExamStatus::cases(),
            'filters' => array_merge($filters, ['academic_session_id' => $sessionId]),
            ...$this->academicFilterOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.exams.create', [
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
        ]);
    }

    public function store(StoreExamRequest $request): RedirectResponse
    {
        $exam = $this->exams->createExam($request->validated());

        return redirect()->route('admin.exams.show', $exam)->with('success', 'Exam created.');
    }

    public function show(Exam $exam): View
    {
        $exam->load(['academicSession', 'schedules.schoolClass', 'schedules.subject']);

        return view('admin.exams.show', [
            'exam' => $exam,
            'schedules' => $exam->schedules->sortBy(['exam_date', 'start_time']),
        ]);
    }

    public function edit(Exam $exam): View
    {
        return view('admin.exams.edit', [
            'exam' => $exam,
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
        ]);
    }

    public function update(UpdateExamRequest $request, Exam $exam): RedirectResponse
    {
        $this->exams->updateExam($exam, $request->validated());

        return redirect()->route('admin.exams.show', $exam)->with('success', 'Exam updated.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $this->exams->deleteExam($exam);

        return redirect()->route('admin.exams.index')->with('success', 'Exam deleted.');
    }

    public function activate(Exam $exam): RedirectResponse
    {
        $this->exams->activate($exam);

        return back()->with('success', 'Exam activated for mark entry.');
    }

    public function publish(Exam $exam): RedirectResponse
    {
        $this->exams->publish($exam, request()->user());

        return back()->with('success', 'Results published.');
    }

    public function unpublish(Exam $exam): RedirectResponse
    {
        $this->exams->unpublish($exam);

        return back()->with('success', 'Results unpublished.');
    }
}
