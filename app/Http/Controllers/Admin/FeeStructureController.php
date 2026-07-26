<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithListFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeeStructureRequest;
use App\Http\Requests\UpdateFeeStructureRequest;
use App\Models\AcademicSession;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\SchoolClass;
use App\Services\FeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class FeeStructureController extends Controller implements HasMiddleware
{
    use InteractsWithListFilters;

    public function __construct(private readonly FeeService $fees) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:fees.view|fees.manage', only: ['index']),
            new Middleware('permission:fees.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $this->validatedListFilters($request, [
            'fee_type_id' => ['nullable', 'integer', 'exists:fee_types,id'],
        ]);
        $sessionId = $this->resolveSessionFilter($request, $filters['academic_session_id'] ?? null);

        $structures = FeeStructure::query()
            ->with(['academicSession', 'schoolClass', 'feeType'])
            ->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->where('class_id', $id))
            ->when($filters['fee_type_id'] ?? null, fn ($q, $id) => $q->where('fee_type_id', $id))
            ->orderBy('class_id')
            ->orderBy('fee_type_id')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.fee-structures.index', [
            'structures' => $structures,
            'feeTypes' => FeeType::orderBy('name')->get(),
            'filters' => array_merge($filters, ['academic_session_id' => $sessionId]),
            ...$this->academicFilterOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.fee-structures.create', $this->formOptions());
    }

    public function store(StoreFeeStructureRequest $request): RedirectResponse
    {
        $this->fees->createFeeStructure($request->validated());

        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure created.');
    }

    public function edit(FeeStructure $feeStructure): View
    {
        return view('admin.fee-structures.edit', array_merge($this->formOptions(), [
            'structure' => $feeStructure,
        ]));
    }

    public function update(UpdateFeeStructureRequest $request, FeeStructure $feeStructure): RedirectResponse
    {
        $this->fees->updateFeeStructure($feeStructure, $request->validated());

        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure updated.');
    }

    public function destroy(FeeStructure $feeStructure): RedirectResponse
    {
        $this->fees->deleteFeeStructure($feeStructure);

        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'feeTypes' => FeeType::orderBy('name')->get(),
        ];
    }
}
