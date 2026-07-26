<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Models\AcademicSession;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $accountant;

    private AcademicSession $session;

    private SchoolClass $class;

    private StudentEnrollment $enrollment;

    private FeeType $feeType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
        $this->accountant = User::factory()->create()->assignRole('accountant');

        $this->session = AcademicSession::factory()->current()->create();
        $this->class = SchoolClass::factory()->create(['numeric_order' => 6]);
        $section = Section::factory()->create();

        $this->enrollment = StudentEnrollment::factory()->create([
            'student_id' => Student::factory()->create()->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $section->id,
            'status' => EnrollmentStatus::Active,
        ]);

        $this->feeType = FeeType::factory()->create(['name' => 'Tuition Fee']);
        FeeStructure::factory()->create([
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'fee_type_id' => $this->feeType->id,
            'amount' => 1000,
        ]);
    }

    public function test_admin_can_generate_invoices_from_fee_structures(): void
    {
        $this->actingAs($this->admin)->post('/admin/invoices', [
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'due_date' => '2026-08-15',
        ])->assertRedirect();

        $invoice = Invoice::firstOrFail();
        $this->assertSame('INV000001', $invoice->invoice_no);
        $this->assertEquals(1000, (float) $invoice->total);
        $this->assertEquals(1000, (float) $invoice->due);
        $this->assertSame(InvoiceStatus::Unpaid, $invoice->status);
        $this->assertCount(1, $invoice->items);
    }

    public function test_generate_skips_enrollments_that_already_have_an_invoice(): void
    {
        $this->actingAs($this->admin)->post('/admin/invoices', [
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
        ])->assertRedirect();

        $this->actingAs($this->admin)->post('/admin/invoices', [
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
        ])->assertRedirect();

        $this->assertDatabaseCount('invoices', 1);
    }

    public function test_accountant_can_collect_partial_and_full_payment(): void
    {
        $this->actingAs($this->admin)->post('/admin/invoices', [
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
        ]);

        $invoice = Invoice::firstOrFail();

        $this->actingAs($this->accountant)->post('/admin/payments', [
            'invoice_id' => $invoice->id,
            'amount' => 400,
            'method' => PaymentMethod::Cash->value,
        ])->assertRedirect();

        $invoice->refresh();
        $this->assertSame(InvoiceStatus::Partial, $invoice->status);
        $this->assertEquals(400, (float) $invoice->paid);
        $this->assertEquals(600, (float) $invoice->due);

        $this->actingAs($this->accountant)->post('/admin/payments', [
            'invoice_id' => $invoice->id,
            'amount' => 600,
            'method' => PaymentMethod::BankTransfer->value,
            'transaction_ref' => 'TXN-1',
        ])->assertRedirect();

        $invoice->refresh();
        $this->assertSame(InvoiceStatus::Paid, $invoice->status);
        $this->assertEquals(0, (float) $invoice->due);
    }

    public function test_payment_cannot_exceed_remaining_due(): void
    {
        $this->actingAs($this->admin)->post('/admin/invoices', [
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
        ]);

        $invoice = Invoice::firstOrFail();

        $this->actingAs($this->accountant)->post('/admin/payments', [
            'invoice_id' => $invoice->id,
            'amount' => 1500,
            'method' => PaymentMethod::Cash->value,
        ])->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_teacher_cannot_access_fees_routes(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/invoices')->assertForbidden();
        $this->actingAs($teacher)->get('/admin/payments')->assertForbidden();
    }

    public function test_receipt_pdf_downloads(): void
    {
        $this->actingAs($this->admin)->post('/admin/invoices', [
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
        ]);

        $invoice = Invoice::firstOrFail();
        $this->actingAs($this->accountant)->post('/admin/payments', [
            'invoice_id' => $invoice->id,
            'amount' => 1000,
            'method' => PaymentMethod::Cash->value,
        ]);

        $payment = Payment::firstOrFail();

        $this->actingAs($this->accountant)
            ->get("/admin/payments/{$payment->id}/receipt")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_reversing_payment_recalculates_invoice(): void
    {
        $this->actingAs($this->admin)->post('/admin/invoices', [
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
        ]);
        $invoice = Invoice::firstOrFail();

        $this->actingAs($this->accountant)->post('/admin/payments', [
            'invoice_id' => $invoice->id,
            'amount' => 500,
            'method' => PaymentMethod::Cash->value,
        ]);

        $payment = Payment::firstOrFail();
        $this->actingAs($this->accountant)->delete("/admin/payments/{$payment->id}")->assertRedirect();

        $invoice->refresh();
        $this->assertSame(InvoiceStatus::Unpaid, $invoice->status);
        $this->assertEquals(0, (float) $invoice->paid);
        $this->assertEquals(1000, (float) $invoice->due);
        $this->assertSoftDeleted('payments', ['id' => $payment->id]);
    }
}
