<?php

namespace Tests\Feature;

use App\Enums\AdmissionStatus;
use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Models\AcademicSession;
use App\Models\Admission;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\Invoice;
use App\Models\Mark;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $accountant;

    private User $teacher;

    private AcademicSession $session;

    private SchoolClass $class;

    private Section $section;

    private StudentEnrollment $enrollment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
        $this->accountant = User::factory()->create()->assignRole('accountant');
        $this->teacher = User::factory()->create()->assignRole('teacher');

        $this->session = AcademicSession::factory()->current()->create();
        $this->class = SchoolClass::factory()->create(['numeric_order' => 5]);
        $this->section = Section::factory()->create(['name' => 'A']);

        $this->enrollment = StudentEnrollment::factory()->create([
            'student_id' => Student::factory()->create(['first_name' => 'Report', 'last_name' => 'Student'])->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => 1,
            'status' => EnrollmentStatus::Active,
        ]);
    }

    public function test_teacher_cannot_access_reports_hub(): void
    {
        $this->actingAs($this->teacher)->get('/admin/reports')->assertForbidden();
    }

    public function test_admin_and_accountant_can_open_reports_hub(): void
    {
        $this->actingAs($this->admin)->get('/admin/reports')->assertOk()->assertSee('Student List');
        $this->actingAs($this->accountant)->get('/admin/reports')->assertOk();
    }

    public function test_student_list_exports_pdf_and_excel(): void
    {
        $query = [
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
        ];

        $this->actingAs($this->admin)
            ->get('/admin/reports/students?'.http_build_query($query))
            ->assertOk()
            ->assertSee('Report Student');

        $this->actingAs($this->admin)
            ->get('/admin/reports/students?'.http_build_query($query + ['export' => 'pdf']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($this->admin)
            ->get('/admin/reports/students?'.http_build_query($query + ['export' => 'xlsx']))
            ->assertOk();
    }

    public function test_attendance_register_and_fee_reports(): void
    {
        Attendance::factory()->create([
            'enrollment_id' => $this->enrollment->id,
            'date' => now()->toDateString(),
            'status' => AttendanceStatus::Present,
            'marked_by' => $this->admin->id,
        ]);

        $invoice = Invoice::factory()->create([
            'enrollment_id' => $this->enrollment->id,
            'academic_session_id' => $this->session->id,
            'status' => InvoiceStatus::Unpaid,
            'total' => 500,
            'paid' => 0,
            'due' => 500,
            'due_date' => now()->subDay()->toDateString(),
        ]);

        Payment::factory()->create([
            'invoice_id' => $invoice->id,
            'amount' => 100,
            'method' => PaymentMethod::Cash,
            'received_by' => $this->accountant->id,
            'paid_at' => now(),
        ]);

        $this->actingAs($this->admin)->get('/admin/reports/attendance-register?'.http_build_query([
            'month' => now()->format('Y-m'),
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
        ]))->assertOk()->assertSee('Report Student');

        $this->actingAs($this->accountant)->get('/admin/reports/fee-collection?'.http_build_query([
            'period' => 'daily',
            'date' => now()->toDateString(),
        ]))->assertOk()->assertSee('100.00');

        $this->actingAs($this->accountant)->get('/admin/reports/fee-defaulters')
            ->assertOk()
            ->assertSee($invoice->invoice_no);
    }

    public function test_marksheet_and_admission_register_exports(): void
    {
        $exam = Exam::factory()->create([
            'academic_session_id' => $this->session->id,
            'name' => 'Midterm',
        ]);
        $subject = Subject::factory()->create(['code' => 'MATH']);
        $schedule = ExamSchedule::factory()->create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $subject->id,
            'full_marks' => 100,
            'pass_marks' => 40,
        ]);
        Mark::factory()->create([
            'exam_schedule_id' => $schedule->id,
            'enrollment_id' => $this->enrollment->id,
            'marks_obtained' => 88,
            'entered_by' => $this->admin->id,
        ]);

        Admission::factory()->create([
            'academic_session_id' => $this->session->id,
            'applied_class_id' => $this->class->id,
            'status' => AdmissionStatus::Pending,
            'first_name' => 'Applicant',
            'last_name' => 'One',
        ]);

        $this->actingAs($this->admin)->get('/admin/reports/marksheets?'.http_build_query([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
        ]))->assertOk()->assertSee('88');

        $this->actingAs($this->admin)
            ->get('/admin/reports/marksheets?'.http_build_query([
                'exam_id' => $exam->id,
                'class_id' => $this->class->id,
                'export' => 'xlsx',
            ]))
            ->assertOk();

        $this->actingAs($this->admin)->get('/admin/reports/admissions')
            ->assertOk()
            ->assertSee('Applicant One');

        $this->actingAs($this->admin)
            ->get('/admin/reports/admissions?export=pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
