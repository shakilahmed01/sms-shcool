<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeeStructureRequest;
use App\Http\Requests\UpdateFeeStructureRequest;
use App\Models\AcademicSession;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\SchoolClass;
use App\Services\FeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class FeeStructureController extends Controller implements HasMiddleware
{
    public function __construct(private readonly FeeService $fees) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:fees.view|fees.manage', only: ['index']),
            new Middleware('permission:fees.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.fee-structures.index', [
            'structures' => FeeStructure::with(['academicSession', 'schoolClass', 'feeType'])
                ->orderBy('academic_session_id')
                ->orderBy('class_id')
                ->get(),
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
