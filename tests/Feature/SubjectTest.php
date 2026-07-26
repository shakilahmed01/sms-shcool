<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_can_create_subject(): void
    {
        $this->actingAs($this->admin)->post('/admin/subjects', [
            'name' => 'Mathematics',
            'code' => 'MATH',
            'type' => 'theory',
        ])->assertRedirect('/admin/subjects');

        $this->assertDatabaseHas('subjects', ['code' => 'MATH', 'type' => 'theory']);
    }

    public function test_subject_code_must_be_unique(): void
    {
        Subject::factory()->create(['code' => 'MATH']);

        $this->actingAs($this->admin)->post('/admin/subjects', [
            'name' => 'Maths', 'code' => 'MATH', 'type' => 'theory',
        ])->assertSessionHasErrors('code');
    }

    public function test_subject_type_must_be_valid(): void
    {
        $this->actingAs($this->admin)->post('/admin/subjects', [
            'name' => 'Maths', 'code' => 'MATH2', 'type' => 'invalid',
        ])->assertSessionHasErrors('type');
    }

    public function test_admin_can_update_and_delete_subject(): void
    {
        $subject = Subject::factory()->create();

        $this->actingAs($this->admin)->put("/admin/subjects/{$subject->id}", [
            'name' => 'Renamed', 'code' => $subject->code, 'type' => 'practical',
        ])->assertRedirect('/admin/subjects');
        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'name' => 'Renamed', 'type' => 'practical']);

        $this->actingAs($this->admin)->delete("/admin/subjects/{$subject->id}")
            ->assertRedirect('/admin/subjects');
        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }

    public function test_teacher_cannot_manage_subjects(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/subjects')->assertForbidden();
    }
}
