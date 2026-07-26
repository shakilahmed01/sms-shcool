<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeeTypeRequest;
use App\Http\Requests\UpdateFeeTypeRequest;
use App\Models\FeeType;
use App\Services\FeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class FeeTypeController extends Controller implements HasMiddleware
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
        return view('admin.fee-types.index', [
            'feeTypes' => FeeType::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.fee-types.create');
    }

    public function store(StoreFeeTypeRequest $request): RedirectResponse
    {
        $this->fees->createFeeType($request->validated());

        return redirect()->route('admin.fee-types.index')->with('success', 'Fee type created.');
    }

    public function edit(FeeType $feeType): View
    {
        return view('admin.fee-types.edit', ['feeType' => $feeType]);
    }

    public function update(UpdateFeeTypeRequest $request, FeeType $feeType): RedirectResponse
    {
        $this->fees->updateFeeType($feeType, $request->validated());

        return redirect()->route('admin.fee-types.index')->with('success', 'Fee type updated.');
    }

    public function destroy(FeeType $feeType): RedirectResponse
    {
        $this->fees->deleteFeeType($feeType);

        return redirect()->route('admin.fee-types.index')->with('success', 'Fee type deleted.');
    }
}
