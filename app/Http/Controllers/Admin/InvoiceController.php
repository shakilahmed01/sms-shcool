<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatus;
use App\Http\Controllers\Concerns\InteractsWithListFilters;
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
    use InteractsWithListFilters;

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
        $filters = $this->validatedListFilters($request, [
            'status' => ['nullable', 'in:'.implode(',', array_column(InvoiceStatus::cases(), 'value'))],
        ]);
        $sessionId = $this->resolveSessionFilter($request, $filters['academic_session_id'] ?? null);

        $invoices = Invoice::query()
            ->with(['enrollment.student', 'enrollment.schoolClass', 'enrollment.section', 'academicSession'])
            ->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['class_id'] ?? null, function ($q, $classId) {
                $q->whereHas('enrollment', fn ($eq) => $eq->where('class_id', $classId));
            })
            ->when($filters['q'] ?? null, function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('invoice_no', 'like', "%{$search}%")
                        ->orWhereHas('enrollment.student', function ($sq) use ($search) {
                            $sq->where('admission_no', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'statuses' => InvoiceStatus::cases(),
            'filters' => array_merge($filters, ['academic_session_id' => $sessionId]),
            ...$this->academicFilterOptions(),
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
