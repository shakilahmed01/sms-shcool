<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\FeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class PaymentController extends Controller implements HasMiddleware
{
    public function __construct(private readonly FeeService $fees) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:payments.view|payments.collect', only: ['index', 'show', 'receipt']),
            new Middleware('permission:payments.collect', only: ['create', 'store', 'destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'method' => ['nullable', 'in:'.implode(',', array_column(PaymentMethod::cases(), 'value'))],
            'invoice_id' => ['nullable', 'integer', 'exists:invoices,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $payments = Payment::query()
            ->with(['invoice.enrollment.student', 'receiver'])
            ->when($filters['invoice_id'] ?? null, fn ($q, $id) => $q->where('invoice_id', $id))
            ->when($filters['method'] ?? null, fn ($q, $method) => $q->where('method', $method))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('paid_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('paid_at', '<=', $to))
            ->when($filters['q'] ?? null, function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('transaction_ref', 'like', "%{$search}%")
                        ->orWhereHas('invoice', function ($iq) use ($search) {
                            $iq->where('invoice_no', 'like', "%{$search}%")
                                ->orWhereHas('enrollment.student', function ($sq) use ($search) {
                                    $sq->where('admission_no', 'like', "%{$search}%")
                                        ->orWhere('first_name', 'like', "%{$search}%")
                                        ->orWhere('last_name', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->orderByDesc('paid_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'filters' => $filters,
            'methods' => PaymentMethod::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $invoiceId = $request->integer('invoice_id') ?: null;
        $invoice = $invoiceId
            ? Invoice::with(['enrollment.student', 'enrollment.schoolClass'])->findOrFail($invoiceId)
            : null;

        $openInvoices = Invoice::query()
            ->with(['enrollment.student', 'enrollment.schoolClass'])
            ->whereIn('status', [InvoiceStatus::Unpaid, InvoiceStatus::Partial])
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return view('admin.payments.create', [
            'invoice' => $invoice,
            'openInvoices' => $openInvoices,
            'methods' => PaymentMethod::cases(),
        ]);
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $payment = $this->fees->recordPayment($request->validated(), $request->user());

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', 'Payment recorded.');
    }

    public function show(Payment $payment): View
    {
        $payment->load([
            'invoice.enrollment.student',
            'invoice.enrollment.schoolClass',
            'invoice.enrollment.section',
            'invoice.items.feeType',
            'receiver',
        ]);

        return view('admin.payments.show', ['payment' => $payment]);
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $invoiceId = $payment->invoice_id;
        $this->fees->deletePayment($payment);

        return redirect()
            ->route('admin.invoices.show', $invoiceId)
            ->with('success', 'Payment reversed.');
    }

    public function receipt(Payment $payment): SymfonyResponse
    {
        $pdf = $this->fees->receiptPdf($payment);

        return $pdf->download($payment->invoice->invoice_no.'-receipt.pdf');
    }
}
