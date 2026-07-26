<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\InvoiceStatus;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\SchoolSetting;
use App\Models\StudentEnrollment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FeeService
{
    /**
     * @param  array{name: string, description?: ?string, is_recurring: bool}  $data
     */
    public function createFeeType(array $data): FeeType
    {
        return FeeType::create($data);
    }

    /**
     * @param  array{name: string, description?: ?string, is_recurring: bool}  $data
     */
    public function updateFeeType(FeeType $feeType, array $data): FeeType
    {
        $feeType->update($data);

        return $feeType->refresh();
    }

    public function deleteFeeType(FeeType $feeType): void
    {
        if ($feeType->feeStructures()->exists() || $feeType->invoiceItems()->exists()) {
            throw ValidationException::withMessages([
                'fee_type' => 'This fee type is in use and cannot be deleted.',
            ]);
        }

        $feeType->delete();
    }

    /**
     * @param  array{academic_session_id: int, class_id: int, fee_type_id: int, amount: float|int|string, due_day?: ?int}  $data
     */
    public function createFeeStructure(array $data): FeeStructure
    {
        $this->assertAmount((float) $data['amount']);

        return FeeStructure::create($data);
    }

    /**
     * @param  array{academic_session_id: int, class_id: int, fee_type_id: int, amount: float|int|string, due_day?: ?int}  $data
     */
    public function updateFeeStructure(FeeStructure $structure, array $data): FeeStructure
    {
        $this->assertAmount((float) $data['amount']);
        $structure->update($data);

        return $structure->refresh();
    }

    public function deleteFeeStructure(FeeStructure $structure): void
    {
        $structure->delete();
    }

    /**
     * Generate one invoice per active enrollment for the class/session from fee structures.
     * Skips enrollments that already have a non-cancelled invoice for this session.
     *
     * @return array{created: int, skipped: int, invoices: Collection<int, Invoice>}
     */
    public function generateInvoices(int $sessionId, int $classId, ?string $dueDate = null): array
    {
        $structures = FeeStructure::query()
            ->with('feeType')
            ->where('academic_session_id', $sessionId)
            ->where('class_id', $classId)
            ->get();

        if ($structures->isEmpty()) {
            throw ValidationException::withMessages([
                'class_id' => 'No fee structures found for this class and session.',
            ]);
        }

        $enrollments = StudentEnrollment::query()
            ->where('academic_session_id', $sessionId)
            ->where('class_id', $classId)
            ->where('status', EnrollmentStatus::Active)
            ->orderBy('roll_no')
            ->get();

        if ($enrollments->isEmpty()) {
            throw ValidationException::withMessages([
                'class_id' => 'No active enrollments found for this class and session.',
            ]);
        }

        $resolvedDue = $dueDate
            ? Carbon::parse($dueDate)->toDateString()
            : $this->defaultDueDate($structures);

        $created = collect();
        $skipped = 0;

        DB::transaction(function () use ($enrollments, $structures, $sessionId, $resolvedDue, &$created, &$skipped) {
            foreach ($enrollments as $enrollment) {
                $exists = Invoice::query()
                    ->where('enrollment_id', $enrollment->id)
                    ->where('academic_session_id', $sessionId)
                    ->where('status', '!=', InvoiceStatus::Cancelled)
                    ->exists();

                if ($exists) {
                    $skipped++;

                    continue;
                }

                $created->push($this->createInvoiceFromStructures($enrollment, $structures, $resolvedDue));
            }
        });

        return [
            'created' => $created->count(),
            'skipped' => $skipped,
            'invoices' => $created,
        ];
    }

    /**
     * @param  array{
     *     invoice_id: int,
     *     amount: float|int|string,
     *     method: string,
     *     transaction_ref?: ?string,
     *     paid_at?: ?string,
     *     remarks?: ?string
     * }  $data
     */
    public function recordPayment(array $data, User $receiver): Payment
    {
        return DB::transaction(function () use ($data, $receiver) {
            /** @var Invoice $invoice */
            $invoice = Invoice::query()->lockForUpdate()->findOrFail($data['invoice_id']);

            if ($invoice->status === InvoiceStatus::Cancelled) {
                throw ValidationException::withMessages([
                    'invoice_id' => 'Cannot collect payment on a cancelled invoice.',
                ]);
            }

            if ($invoice->status === InvoiceStatus::Paid || (float) $invoice->due <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'This invoice is already fully paid.',
                ]);
            }

            $amount = round((float) $data['amount'], 2);

            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount must be greater than zero.',
                ]);
            }

            if ($amount > (float) $invoice->due + 0.00001) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed remaining due of '.$invoice->due.'.',
                ]);
            }

            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'method' => $data['method'],
                'transaction_ref' => $data['transaction_ref'] ?? null,
                'received_by' => $receiver->id,
                'paid_at' => isset($data['paid_at']) ? Carbon::parse($data['paid_at']) : now(),
                'remarks' => $data['remarks'] ?? null,
            ]);

            $this->recalculateInvoice($invoice);

            return $payment->fresh(['invoice', 'receiver']);
        });
    }

    public function deletePayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $invoice = Invoice::query()->lockForUpdate()->findOrFail($payment->invoice_id);
            $payment->delete();
            $this->recalculateInvoice($invoice);
        });
    }

    public function cancelInvoice(Invoice $invoice): Invoice
    {
        if ((float) $invoice->paid > 0) {
            throw ValidationException::withMessages([
                'invoice' => 'Invoices with payments cannot be cancelled. Reverse payments first.',
            ]);
        }

        $invoice->update([
            'status' => InvoiceStatus::Cancelled,
            'due' => 0,
        ]);

        return $invoice->refresh();
    }

    public function receiptPdf(Payment $payment)
    {
        $payment->load([
            'invoice.enrollment.student',
            'invoice.enrollment.schoolClass',
            'invoice.enrollment.section',
            'invoice.academicSession',
            'invoice.items.feeType',
            'receiver',
        ]);

        return Pdf::loadView('admin.payments.receipt-pdf', [
            'payment' => $payment,
            'invoice' => $payment->invoice,
            'school' => SchoolSetting::current(),
        ])->setPaper('a4');
    }

    public function recalculateInvoice(Invoice $invoice): Invoice
    {
        $paid = (float) $invoice->payments()->sum('amount');
        $total = (float) $invoice->total;
        $due = max(0, round($total - $paid, 2));

        $status = match (true) {
            $invoice->status === InvoiceStatus::Cancelled => InvoiceStatus::Cancelled,
            $paid <= 0 => InvoiceStatus::Unpaid,
            $due <= 0 => InvoiceStatus::Paid,
            default => InvoiceStatus::Partial,
        };

        $invoice->update([
            'paid' => round($paid, 2),
            'due' => $due,
            'status' => $status,
        ]);

        return $invoice->refresh();
    }

    /**
     * @param  Collection<int, FeeStructure>  $structures
     */
    private function createInvoiceFromStructures(StudentEnrollment $enrollment, Collection $structures, string $dueDate): Invoice
    {
        $total = round((float) $structures->sum(fn (FeeStructure $s) => (float) $s->amount), 2);

        $invoice = Invoice::create([
            'invoice_no' => $this->nextInvoiceNo(),
            'enrollment_id' => $enrollment->id,
            'academic_session_id' => $enrollment->academic_session_id,
            'total' => $total,
            'paid' => 0,
            'due' => $total,
            'status' => InvoiceStatus::Unpaid,
            'due_date' => $dueDate,
        ]);

        foreach ($structures as $structure) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'fee_type_id' => $structure->fee_type_id,
                'amount' => $structure->amount,
                'description' => $structure->feeType->name,
            ]);
        }

        return $invoice->load('items');
    }

    private function nextInvoiceNo(): string
    {
        $latest = Invoice::withTrashed()
            ->where('invoice_no', 'like', 'INV%')
            ->orderByDesc('id')
            ->value('invoice_no');

        $seq = 1;
        if ($latest && preg_match('/INV(\d+)/', $latest, $m)) {
            $seq = (int) $m[1] + 1;
        }

        return 'INV'.str_pad((string) $seq, 6, '0', STR_PAD_LEFT);
    }

    /**
     * @param  Collection<int, FeeStructure>  $structures
     */
    private function defaultDueDate(Collection $structures): string
    {
        $dueDay = $structures->pluck('due_day')->filter()->min();

        if ($dueDay) {
            $date = now()->day((int) min(28, $dueDay));

            if ($date->lt(now()->startOfDay())) {
                $date->addMonth();
            }

            return $date->toDateString();
        }

        return now()->addDays(14)->toDateString();
    }

    private function assertAmount(float $amount): void
    {
        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Amount must be greater than zero.',
            ]);
        }
    }
}
