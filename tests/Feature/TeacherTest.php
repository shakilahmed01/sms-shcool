<?php

namespace Tests\Feature;

use App\Enums\TeacherStatus;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_can_list_teachers(): void
    {
        $teacher = Teacher::factory()->create();

        $this->actingAs($this->admin)
            ->get('/admin/teachers')
            ->assertOk();

        $this->assertTrue($teacher->user()->exists());
    }

    public function test_admin_can_create_teacher_with_user_and_role(): void
    {
        $this->actingAs($this->admin)->post('/admin/teachers', [
            'name' => 'Jane Teacher',
            'email' => 'jane.teacher@school.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'employee_no' => 'T2001',
            'phone' => '01711111111',
            'join_date' => '2025-01-15',
            'status' => TeacherStatus::Active->value,
        ])->assertRedirect('/admin/teachers');

        $this->assertDatabaseHas('teachers', ['employee_no' => 'T2001']);
        $user = User::where('email', 'jane.teacher@school.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('teacher'));
        $this->assertDatabaseHas('teachers', ['user_id' => $user->id, 'employee_no' => 'T2001']);
    }

    public function test_employee_no_must_be_unique(): void
    {
        Teacher::factory()->create(['employee_no' => 'T2001']);

        $this->actingAs($this->admin)->post('/admin/teachers', [
            'name' => 'Other',
            'email' => 'other@school.test',
            'employee_no' => 'T2001',
            'status' => TeacherStatus::Active->value,
        ])->assertSessionHasErrors('employee_no');
    }

    public function test_admin_can_update_and_delete_teacher_without_deleting_user(): void
    {
        $teacher = Teacher::factory()->create(['employee_no' => 'T3001']);
        $userId = $teacher->user_id;

        $this->actingAs($this->admin)->put("/admin/teachers/{$teacher->id}", [
            'name' => 'Updated Name',
            'email' => $teacher->user->email,
            'employee_no' => 'T3002',
            'phone' => '01999999999',
            'join_date' => '2024-06-01',
            'status' => TeacherStatus::Inactive->value,
        ])->assertRedirect('/admin/teachers');

        $this->assertDatabaseHas('teachers', ['id' => $teacher->id, 'employee_no' => 'T3002']);
        $this->assertDatabaseHas('users', ['id' => $userId, 'name' => 'Updated Name']);

        $this->actingAs($this->admin)->delete("/admin/teachers/{$teacher->id}")
            ->assertRedirect('/admin/teachers');

        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);
        $this->assertDatabaseHas('users', ['id' => $userId]);
    }

    public function test_teacher_cannot_access_admin_teacher_routes(): void
    {
        $teacherUser = User::factory()->create()->assignRole('teacher');
        $teacher = Teacher::factory()->create();

        $this->actingAs($teacherUser)->get('/admin/teachers')->assertForbidden();
        $this->actingAs($teacherUser)->post('/admin/teachers', [
            'name' => 'X', 'email' => 'x@test.com', 'employee_no' => 'TX', 'status' => 'active',
        ])->assertForbidden();
        $this->actingAs($teacherUser)->get("/admin/teachers/{$teacher->id}/edit")->assertForbidden();
    }
}
