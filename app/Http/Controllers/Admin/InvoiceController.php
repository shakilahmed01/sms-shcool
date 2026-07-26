<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateInvoicesRequest;
use App\Models\AcademicSession;
use App\Models\Invoice;
use App\Models\SchoolClass;
use App\Services\FeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class InvoiceController extends Controller implements HasMiddleware
{
    public function __construct(private readonly FeeService $fees) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:fees.view|fees.manage|payments.view', only: ['index', 'show']),
            new Middleware('permission:fees.manage', only: ['create', 'store', 'destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $invoices = Invoice::query()
            ->with(['enrollment.student', 'enrollment.schoolClass', 'enrollment.section', 'academicSession'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($request->filled('academic_session_id'), fn ($q) => $q->where('academic_session_id', $request->integer('academic_session_id')))
            ->when($request->filled('class_id'), function ($q) use ($request) {
                $q->whereHas('enrollment', fn ($eq) => $eq->where('class_id', $request->integer('class_id')));
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'statuses' => InvoiceStatus::cases(),
            'filters' => [
                'status' => $status,
                'academic_session_id' => $request->integer('academic_session_id') ?: null,
                'class_id' => $request->integer('class_id') ?: null,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.invoices.generate', [
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
        ]);
    }

    public function store(GenerateInvoicesRequest $request): RedirectResponse
    {
        $result = $this->fees->generateInvoices(
            (int) $request->validated('academic_session_id'),
            (int) $request->validated('class_id'),
            $request->validated('due_date'),
        );

        return redirect()
            ->route('admin.invoices.index', [
                'academic_session_id' => $request->validated('academic_session_id'),
                'class_id' => $request->validated('class_id'),
            ])
            ->with('success', "Generated {$result['created']} invoice(s); skipped {$result['skipped']}.");
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load([
            'enrollment.student',
            'enrollment.schoolClass',
            'enrollment.section',
            'academicSession',
            'items.feeType',
            'payments.receiver',
        ]);

        return view('admin.invoices.show', ['invoice' => $invoice]);
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $this->fees->cancelInvoice($invoice);

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice cancelled.');
    }
}
