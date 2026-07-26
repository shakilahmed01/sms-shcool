<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ParentRelation;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuardianRequest;
use App\Http\Requests\UpdateGuardianRequest;
use App\Models\Guardian;
use App\Models\Student;
use App\Services\GuardianService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class GuardianController extends Controller implements HasMiddleware
{
    public function __construct(private readonly GuardianService $guardians) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:parents.view', only: ['index']),
            new Middleware('permission:parents.create', only: ['create', 'store']),
            new Middleware('permission:parents.update', only: ['edit', 'update']),
            new Middleware('permission:parents.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.parents.index', [
            'parents' => Guardian::with(['user', 'students'])->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.parents.create', $this->formOptions());
    }

    public function store(StoreGuardianRequest $request): RedirectResponse
    {
        $this->guardians->create($request->validated());

        return redirect()->route('admin.parents.index')->with('success', 'Parent created.');
    }

    public function edit(Guardian $parent): View
    {
        return view('admin.parents.edit', [
            'parent' => $parent->load(['user', 'students']),
            ...$this->formOptions(),
        ]);
    }

    public function update(UpdateGuardianRequest $request, Guardian $parent): RedirectResponse
    {
        $this->guardians->update($parent, $request->validated());

        return redirect()->route('admin.parents.index')->with('success', 'Parent updated.');
    }

    public function destroy(Guardian $parent): RedirectResponse
    {
        $this->guardians->delete($parent);

        return redirect()->route('admin.parents.index')->with('success', 'Parent deleted.');
    }

    /**
     * @return array{students: \Illuminate\Support\Collection, relations: list<ParentRelation>}
     */
    private function formOptions(): array
    {
        return [
            'students' => Student::orderBy('admission_no')->get(),
            'relations' => ParentRelation::cases(),
        ];
    }
}
