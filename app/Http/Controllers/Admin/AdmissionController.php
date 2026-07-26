<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdmissionStatus;
use App\Enums\Gender;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveAdmissionRequest;
use App\Http\Requests\RejectAdmissionRequest;
use App\Http\Requests\StoreAdmissionRequest;
use App\Http\Requests\UpdateAdmissionRequest;
use App\Models\AcademicSession;
use App\Models\Admission;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Services\AdmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdmissionController extends Controller implements HasMiddleware
{
    public function __construct(private readonly AdmissionService $admissions) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:admissions.view', only: ['index', 'show']),
            new Middleware('permission:admissions.create', only: ['create', 'store']),
            new Middleware('permission:admissions.update', only: ['edit', 'update']),
            new Middleware('permission:admissions.delete', only: ['destroy']),
            new Middleware('permission:admissions.approve', only: ['approveForm', 'approve', 'reject']),
        ];
    }

    public function index(Request $request): View
    {
        $query = Admission::with(['appliedClass', 'academicSession', 'reviewer', 'student'])
            ->latest('id');

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        return view('admin.admissions.index', [
            'admissions' => $query->get(),
            'statuses' => AdmissionStatus::cases(),
            'currentStatus' => $status ?: null,
        ]);
    }

    public function create(): View
    {
        return view('admin.admissions.create', $this->formOptions());
    }

    public function store(StoreAdmissionRequest $request): RedirectResponse
    {
        $admission = $this->admissions->create($request->validated());

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('success', 'Application created.');
    }

    public function show(Admission $admission): View
    {
        return view('admin.admissions.show', [
            'admission' => $admission->load(['appliedClass', 'academicSession', 'reviewer', 'student']),
        ]);
    }

    public function edit(Admission $admission): View
    {
        Gate::authorize('update', $admission);

        return view('admin.admissions.edit', [
            'admission' => $admission,
            ...$this->formOptions(),
        ]);
    }

    public function update(UpdateAdmissionRequest $request, Admission $admission): RedirectResponse
    {
        $this->admissions->update($admission, $request->validated());

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('success', 'Application updated.');
    }

    public function destroy(Admission $admission): RedirectResponse
    {
        Gate::authorize('delete', $admission);

        $this->admissions->delete($admission);

        return redirect()->route('admin.admissions.index')->with('success', 'Application deleted.');
    }

    public function approveForm(Admission $admission): View
    {
        Gate::authorize('approve', $admission);

        return view('admin.admissions.approve', [
            'admission' => $admission->load(['appliedClass', 'academicSession']),
            'sections' => Section::orderBy('name')->get(),
        ]);
    }

    public function approve(ApproveAdmissionRequest $request, Admission $admission): RedirectResponse
    {
        $result = $this->admissions->approve($admission, $request->user(), $request->validated());

        return redirect()
            ->route('admin.admissions.show', $result['admission'])
            ->with('success', "Application approved. Student {$result['student']->admission_no} created and enrolled.");
    }

    public function reject(RejectAdmissionRequest $request, Admission $admission): RedirectResponse
    {
        $this->admissions->reject($admission, $request->user(), $request->validated());

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('success', 'Application rejected.');
    }

    /**
     * @return array{
     *     classes: \Illuminate\Support\Collection,
     *     sessions: \Illuminate\Support\Collection,
     *     genders: list<Gender>,
     *     currentSession: ?AcademicSession
     * }
     */
    private function formOptions(): array
    {
        return [
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'genders' => Gender::cases(),
            'currentSession' => AcademicSession::current(),
        ];
    }
}
