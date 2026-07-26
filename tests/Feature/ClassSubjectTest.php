<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassSubjectTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_can_assign_subject_to_class_for_a_session(): void
    {
        $class = SchoolClass::factory()->create();
        $subject = Subject::factory()->create();
        $session = AcademicSession::factory()->current()->create();

        $this->actingAs($this->admin)->post('/admin/class-subjects', [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'academic_session_id' => $session->id,
            'full_marks' => 100,
            'pass_marks' => 33,
        ])->assertRedirect('/admin/class-subjects');

        $this->assertDatabaseHas('class_subjects', [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'academic_session_id' => $session->id,
        ]);
    }

    public function test_pass_marks_cannot_exceed_full_marks(): void
    {
        $class = SchoolClass::factory()->create();
        $subject = Subject::factory()->create();
        $session = AcademicSession::factory()->create();

        $this->actingAs($this->admin)->post('/admin/class-subjects', [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'academic_session_id' => $session->id,
            'full_marks' => 50,
            'pass_marks' => 60,
        ])->assertSessionHasErrors('pass_marks');
    }

    public function test_duplicate_class_subject_for_same_session_is_rejected(): void
    {
        $existing = ClassSubject::factory()->create();

        $this->actingAs($this->admin)->post('/admin/class-subjects', [
            'class_id' => $existing->class_id,
            'subject_id' => $existing->subject_id,
            'academic_session_id' => $existing->academic_session_id,
            'full_marks' => 100,
            'pass_marks' => 33,
        ])->assertSessionHasErrors('class_id');
    }

    public function test_admin_can_update_and_delete_class_subject(): void
    {
        $classSubject = ClassSubject::factory()->create();

        $this->actingAs($this->admin)->put("/admin/class-subjects/{$classSubject->id}", [
            'class_id' => $classSubject->class_id,
            'subject_id' => $classSubject->subject_id,
            'academic_session_id' => $classSubject->academic_session_id,
            'full_marks' => 80,
            'pass_marks' => 27,
        ])->assertRedirect('/admin/class-subjects');
        $this->assertDatabaseHas('class_subjects', ['id' => $classSubject->id, 'full_marks' => 80, 'pass_marks' => 27]);

        $this->actingAs($this->admin)->delete("/admin/class-subjects/{$classSubject->id}")
            ->assertRedirect('/admin/class-subjects');
        $this->assertDatabaseMissing('class_subjects', ['id' => $classSubject->id]);
    }

    public function test_teacher_cannot_manage_class_subjects(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/class-subjects')->assertForbidden();
    }
}
