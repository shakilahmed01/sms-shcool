<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\ClassSection;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassSectionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_can_assign_section_to_class_for_a_session(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create();
        $session = AcademicSession::factory()->current()->create();

        $this->actingAs($this->admin)->post('/admin/class-sections', [
            'class_id' => $class->id,
            'section_id' => $section->id,
            'academic_session_id' => $session->id,
            'capacity' => 40,
        ])->assertRedirect('/admin/class-sections');

        $this->assertDatabaseHas('class_sections', [
            'class_id' => $class->id,
            'section_id' => $section->id,
            'academic_session_id' => $session->id,
            'capacity' => 40,
        ]);
    }

    public function test_duplicate_class_section_for_same_session_is_rejected(): void
    {
        $existing = ClassSection::factory()->create();

        $this->actingAs($this->admin)->post('/admin/class-sections', [
            'class_id' => $existing->class_id,
            'section_id' => $existing->section_id,
            'academic_session_id' => $existing->academic_session_id,
        ])->assertSessionHasErrors('class_id');
    }

    public function test_same_class_section_allowed_in_different_session(): void
    {
        $existing = ClassSection::factory()->create();
        $otherSession = AcademicSession::factory()->create();

        $this->actingAs($this->admin)->post('/admin/class-sections', [
            'class_id' => $existing->class_id,
            'section_id' => $existing->section_id,
            'academic_session_id' => $otherSession->id,
        ])->assertRedirect('/admin/class-sections')->assertSessionHasNoErrors();
    }

    public function test_admin_can_update_and_delete_class_section(): void
    {
        $classSection = ClassSection::factory()->create();

        $this->actingAs($this->admin)->put("/admin/class-sections/{$classSection->id}", [
            'class_id' => $classSection->class_id,
            'section_id' => $classSection->section_id,
            'academic_session_id' => $classSection->academic_session_id,
            'capacity' => 55,
        ])->assertRedirect('/admin/class-sections');
        $this->assertDatabaseHas('class_sections', ['id' => $classSection->id, 'capacity' => 55]);

        $this->actingAs($this->admin)->delete("/admin/class-sections/{$classSection->id}")
            ->assertRedirect('/admin/class-sections');
        $this->assertDatabaseMissing('class_sections', ['id' => $classSection->id]);
    }

    public function test_teacher_cannot_manage_class_sections(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/class-sections')->assertForbidden();
    }
}
