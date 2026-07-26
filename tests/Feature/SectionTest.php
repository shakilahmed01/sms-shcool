<?php

namespace Tests\Feature;

use App\Models\Section;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_can_create_section(): void
    {
        $this->actingAs($this->admin)->post('/admin/sections', ['name' => 'A'])
            ->assertRedirect('/admin/sections');

        $this->assertDatabaseHas('sections', ['name' => 'A']);
    }

    public function test_section_name_must_be_unique(): void
    {
        Section::factory()->create(['name' => 'A']);

        $this->actingAs($this->admin)->post('/admin/sections', ['name' => 'A'])
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_and_delete_section(): void
    {
        $section = Section::factory()->create();

        $this->actingAs($this->admin)->put("/admin/sections/{$section->id}", ['name' => 'Z'])
            ->assertRedirect('/admin/sections');
        $this->assertDatabaseHas('sections', ['id' => $section->id, 'name' => 'Z']);

        $this->actingAs($this->admin)->delete("/admin/sections/{$section->id}")
            ->assertRedirect('/admin/sections');
        $this->assertDatabaseMissing('sections', ['id' => $section->id]);
    }

    public function test_teacher_cannot_manage_sections(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/sections')->assertForbidden();
        $this->actingAs($teacher)->post('/admin/sections', ['name' => 'X'])->assertForbidden();
    }
}
