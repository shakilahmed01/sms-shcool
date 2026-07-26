<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TeacherStatus;
use App\Http\Controllers\Concerns\InteractsWithListFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Models\Teacher;
use App\Services\TeacherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class TeacherController extends Controller implements HasMiddleware
{
    use InteractsWithListFilters;

    public function __construct(private readonly TeacherService $teachers) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:teachers.view', only: ['index']),
            new Middleware('permission:teachers.create', only: ['create', 'store']),
            new Middleware('permission:teachers.update', only: ['edit', 'update']),
            new Middleware('permission:teachers.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $this->validatedListFilters($request, [
            'status' => ['nullable', 'in:'.implode(',', array_column(TeacherStatus::cases(), 'value'))],
        ]);

        $teachers = Teacher::query()
            ->with('user')
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['q'] ?? null, function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('employee_no', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('employee_no')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.teachers.index', [
            'teachers' => $teachers,
            'filters' => $filters,
            'statuses' => TeacherStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('admin.teachers.create', [
            'statuses' => TeacherStatus::cases(),
        ]);
    }

    public function store(StoreTeacherRequest $request): RedirectResponse
    {
        $this->teachers->create($request->validated());

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher created.');
    }

    public function edit(Teacher $teacher): View
    {
        return view('admin.teachers.edit', [
            'teacher' => $teacher->load('user'),
            'statuses' => TeacherStatus::cases(),
        ]);
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher): RedirectResponse
    {
        $this->teachers->update($teacher, $request->validated());

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $this->teachers->delete($teacher);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted.');
    }
}
