<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGradeRequest;
use App\Http\Requests\UpdateGradeRequest;
use App\Models\Grade;
use App\Services\GradeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class GradeController extends Controller implements HasMiddleware
{
    public function __construct(private readonly GradeService $grades) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:exams.view|exams.manage', only: ['index']),
            new Middleware('permission:exams.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.grades.index', [
            'grades' => Grade::query()->orderBy('sort_order')->orderByDesc('min_mark')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.grades.create');
    }

    public function store(StoreGradeRequest $request): RedirectResponse
    {
        $this->grades->create($request->validated());

        return redirect()->route('admin.grades.index')->with('success', 'Grade created.');
    }

    public function edit(Grade $grade): View
    {
        return view('admin.grades.edit', ['grade' => $grade]);
    }

    public function update(UpdateGradeRequest $request, Grade $grade): RedirectResponse
    {
        $this->grades->update($grade, $request->validated());

        return redirect()->route('admin.grades.index')->with('success', 'Grade updated.');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $this->grades->delete($grade);

        return redirect()->route('admin.grades.index')->with('success', 'Grade deleted.');
    }
}
