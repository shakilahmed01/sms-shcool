<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Models\AcademicSession;
use App\Models\ClassSection;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentTest extends TestCase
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

    public function test_admin_can_enroll_student(): void
    {
        $student = Student::factory()->create();

        $this->actingAs($this->admin)->post('/admin/enrollments', [
            'student_id' => $student->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '1',
            'status' => EnrollmentStatus::Active->value,
        ])->assertRedirect('/admin/enrollments');

        $this->assertDatabaseHas('student_enrollments', [
            'student_id' => $student->id,
            'academic_session_id' => $this->session->id,
            'roll_no' => '1',
        ]);
    }

    public function test_roll_no_must_be_unique_per_class_section_session(): void
    {
        $existing = StudentEnrollment::factory()->create([
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '5',
        ]);

        $this->actingAs($this->admin)->post('/admin/enrollments', [
            'student_id' => Student::factory()->create()->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '5',
            'status' => EnrollmentStatus::Active->value,
        ])->assertSessionHasErrors('roll_no');

        $this->assertTrue($existing->exists());
    }

    public function test_duplicate_student_session_enrollment_is_rejected(): void
    {
        $student = Student::factory()->create();
        StudentEnrollment::factory()->create([
            'student_id' => $student->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '1',
        ]);

        $this->actingAs($this->admin)->post('/admin/enrollments', [
            'student_id' => $student->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '2',
            'status' => EnrollmentStatus::Active->value,
        ])->assertSessionHasErrors('student_id');
    }

    public function test_invalid_class_section_session_combination_is_rejected(): void
    {
        $otherSection = Section::factory()->create();
        $student = Student::factory()->create();

        $this->actingAs($this->admin)->post('/admin/enrollments', [
            'student_id' => $student->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $otherSection->id,
            'roll_no' => '1',
            'status' => EnrollmentStatus::Active->value,
        ])->assertSessionHasErrors('class_id');
    }

    public function test_admin_can_update_and_delete_enrollment(): void
    {
        $enrollment = StudentEnrollment::factory()->create([
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '10',
        ]);

        $this->actingAs($this->admin)->put("/admin/enrollments/{$enrollment->id}", [
            'student_id' => $enrollment->student_id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '11',
            'status' => EnrollmentStatus::Transferred->value,
        ])->assertRedirect('/admin/enrollments');

        $this->assertDatabaseHas('student_enrollments', [
            'id' => $enrollment->id,
            'roll_no' => '11',
            'status' => EnrollmentStatus::Transferred->value,
        ]);

        $this->actingAs($this->admin)->delete("/admin/enrollments/{$enrollment->id}")
            ->assertRedirect('/admin/enrollments');

        $this->assertDatabaseMissing('student_enrollments', ['id' => $enrollment->id]);
    }

    public function test_enrollment_relationships(): void
    {
        $student = Student::factory()->create();
        $enrollment = StudentEnrollment::factory()->create([
            'student_id' => $student->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
        ]);

        $this->assertTrue($enrollment->student->is($student));
        $this->assertTrue($enrollment->academicSession->is($this->session));
        $this->assertTrue($enrollment->schoolClass->is($this->class));
        $this->assertTrue($enrollment->section->is($this->section));
        $this->assertTrue($student->enrollments->contains($enrollment));
        $this->assertTrue($this->session->enrollments->contains($enrollment));
    }

    public function test_teacher_cannot_manage_enrollments(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/enrollments')->assertForbidden();
        $this->actingAs($teacher)->post('/admin/enrollments', [
            'student_id' => 1,
            'academic_session_id' => 1,
            'class_id' => 1,
            'section_id' => 1,
            'roll_no' => '1',
            'status' => 'active',
        ])->assertForbidden();
    }
}
