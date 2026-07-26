<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ParentRelation;
use App\Http\Controllers\Concerns\InteractsWithListFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuardianRequest;
use App\Http\Requests\UpdateGuardianRequest;
use App\Models\Guardian;
use App\Models\Student;
use App\Services\GuardianService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class GuardianController extends Controller implements HasMiddleware
{
    use InteractsWithListFilters;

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

    public function index(Request $request): View
    {
        $filters = $this->validatedListFilters($request);

        $parents = Guardian::query()
            ->with(['user', 'students'])
            ->when($filters['q'] ?? null, function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('phone', 'like', "%{$search}%")
                        ->orWhere('occupation', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })
                        ->orWhereHas('students', function ($sq) use ($search) {
                            $sq->where('admission_no', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('id')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.parents.index', [
            'parents' => $parents,
            'filters' => $filters,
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
