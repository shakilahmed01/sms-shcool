<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolClassTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_can_create_class(): void
    {
        $this->actingAs($this->admin)->post('/admin/classes', [
            'name' => 'Class 1',
            'numeric_order' => 1,
        ])->assertRedirect('/admin/classes');

        $this->assertDatabaseHas('classes', ['name' => 'Class 1', 'numeric_order' => 1]);
    }

    public function test_class_name_must_be_unique(): void
    {
        SchoolClass::factory()->create(['name' => 'Class 1']);

        $this->actingAs($this->admin)->post('/admin/classes', [
            'name' => 'Class 1',
            'numeric_order' => 1,
        ])->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_class(): void
    {
        $class = SchoolClass::factory()->create();

        $this->actingAs($this->admin)->put("/admin/classes/{$class->id}", [
            'name' => 'Renamed Class',
            'numeric_order' => 5,
        ])->assertRedirect('/admin/classes');

        $this->assertDatabaseHas('classes', ['id' => $class->id, 'name' => 'Renamed Class']);
    }

    public function test_admin_can_delete_class(): void
    {
        $class = SchoolClass::factory()->create();

        $this->actingAs($this->admin)
            ->delete("/admin/classes/{$class->id}")
            ->assertRedirect('/admin/classes');

        $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    }

    public function test_teacher_cannot_manage_classes(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/classes')->assertForbidden();
        $this->actingAs($teacher)->post('/admin/classes', ['name' => 'X', 'numeric_order' => 1])->assertForbidden();
    }
}
