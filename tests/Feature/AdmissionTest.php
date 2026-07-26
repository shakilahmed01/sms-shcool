<?php

namespace Tests\Feature;

use App\Enums\AdmissionStatus;
use App\Enums\Gender;
use App\Models\AcademicSession;
use App\Models\Admission;
use App\Models\ClassSection;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdmissionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private AcademicSession $session;

    private SchoolClass $class;

    private Section $section;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');

        $this->session = AcademicSession::factory()->current()->create();
        $this->class = SchoolClass::factory()->create();
        $this->section = Section::factory()->create();

        ClassSection::factory()->create([
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'academic_session_id' => $this->session->id,
        ]);
    }

    public function test_admin_can_list_and_create_application(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/admissions')
            ->assertOk();

        $response = $this->actingAs($this->admin)->post('/admin/admissions', [
            'first_name' => 'Rahim',
            'last_name' => 'Uddin',
            'dob' => '2014-03-10',
            'gender' => Gender::Male->value,
            'blood_group' => 'B+',
            'address' => 'Dhaka',
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
            'notes' => 'Walk-in applicant',
        ]);

        $admission = Admission::first();
        $this->assertNotNull($admission);
        $response->assertRedirect("/admin/admissions/{$admission->id}");
        $this->assertSame(AdmissionStatus::Pending, $admission->status);
        $this->assertStringStartsWith('APP', $admission->application_no);
    }

    public function test_admin_can_update_pending_application(): void
    {
        $admission = Admission::factory()->pending()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
        ]);

        $this->actingAs($this->admin)->put("/admin/admissions/{$admission->id}", [
            'first_name' => 'Updated',
            'last_name' => 'Applicant',
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
            'notes' => 'Updated notes',
        ])->assertRedirect("/admin/admissions/{$admission->id}");

        $this->assertDatabaseHas('admissions', [
            'id' => $admission->id,
            'first_name' => 'Updated',
            'notes' => 'Updated notes',
        ]);
    }

    public function test_approving_creates_student_enrollment_and_admission_no(): void
    {
        Student::factory()->create(['admission_no' => 'ADM0020']);

        $admission = Admission::factory()->pending()->create([
            'first_name' => 'Nila',
            'last_name' => 'Akter',
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
        ]);

        $this->actingAs($this->admin)->post("/admin/admissions/{$admission->id}/approve", [
            'section_id' => $this->section->id,
            'roll_no' => '15',
            'notes' => 'Approved after interview',
        ])->assertRedirect("/admin/admissions/{$admission->id}");

        $admission->refresh();
        $this->assertSame(AdmissionStatus::Approved, $admission->status);
        $this->assertSame($this->admin->id, $admission->reviewed_by);
        $this->assertNotNull($admission->student_id);

        $student = $admission->student;
        $this->assertSame('ADM0021', $student->admission_no);
        $this->assertSame('Nila', $student->first_name);

        $this->assertDatabaseHas('student_enrollments', [
            'student_id' => $student->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '15',
        ]);
    }

    public function test_approve_rejects_invalid_class_section_for_session(): void
    {
        $otherSection = Section::factory()->create();
        $admission = Admission::factory()->pending()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
        ]);

        $this->actingAs($this->admin)->post("/admin/admissions/{$admission->id}/approve", [
            'section_id' => $otherSection->id,
            'roll_no' => '1',
        ])->assertSessionHasErrors('section_id');

        $this->assertSame(AdmissionStatus::Pending, $admission->fresh()->status);
        $this->assertDatabaseCount('students', 0);
        $this->assertDatabaseCount('student_enrollments', 0);
    }

    public function test_approve_rejects_duplicate_roll_no(): void
    {
        StudentEnrollment::factory()->create([
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '7',
        ]);

        $admission = Admission::factory()->pending()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
        ]);

        $this->actingAs($this->admin)->post("/admin/admissions/{$admission->id}/approve", [
            'section_id' => $this->section->id,
            'roll_no' => '7',
        ])->assertSessionHasErrors('roll_no');
    }

    public function test_admin_can_reject_pending_application(): void
    {
        $admission = Admission::factory()->pending()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
        ]);

        $this->actingAs($this->admin)->post("/admin/admissions/{$admission->id}/reject", [
            'notes' => 'Incomplete documents',
        ])->assertRedirect("/admin/admissions/{$admission->id}");

        $admission->refresh();
        $this->assertSame(AdmissionStatus::Rejected, $admission->status);
        $this->assertSame('Incomplete documents', $admission->notes);
        $this->assertNull($admission->student_id);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_cannot_review_already_processed_application(): void
    {
        $admission = Admission::factory()->rejected()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
            'reviewed_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)->post("/admin/admissions/{$admission->id}/approve", [
            'section_id' => $this->section->id,
            'roll_no' => '1',
        ])->assertForbidden();

        $this->actingAs($this->admin)->get("/admin/admissions/{$admission->id}/edit")->assertForbidden();
    }

    public function test_admin_can_delete_pending_application_only(): void
    {
        $pending = Admission::factory()->pending()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
        ]);
        $approved = Admission::factory()->approved()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
            'reviewed_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->delete("/admin/admissions/{$pending->id}")
            ->assertRedirect('/admin/admissions');
        $this->assertDatabaseMissing('admissions', ['id' => $pending->id]);

        $this->actingAs($this->admin)
            ->delete("/admin/admissions/{$approved->id}")
            ->assertForbidden();
        $this->assertDatabaseHas('admissions', ['id' => $approved->id]);
    }

    public function test_teacher_cannot_access_admissions(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');
        $admission = Admission::factory()->pending()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
        ]);

        $this->actingAs($teacher)->get('/admin/admissions')->assertForbidden();
        $this->actingAs($teacher)->post('/admin/admissions', [
            'first_name' => 'X',
            'last_name' => 'Y',
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
        ])->assertForbidden();
        $this->actingAs($teacher)->post("/admin/admissions/{$admission->id}/approve", [
            'section_id' => $this->section->id,
            'roll_no' => '1',
        ])->assertForbidden();
    }

    public function test_status_filter_on_index(): void
    {
        Admission::factory()->pending()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
            'first_name' => 'PendingKid',
        ]);
        Admission::factory()->rejected()->create([
            'applied_class_id' => $this->class->id,
            'academic_session_id' => $this->session->id,
            'first_name' => 'RejectedKid',
            'reviewed_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/admissions?status=pending')
            ->assertOk()
            ->assertSee('PendingKid')
            ->assertDontSee('RejectedKid');
    }
}
