<?php

namespace Tests\Feature;

use App\Enums\ParentRelation;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuardianTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_can_create_parent_with_user_role_and_multiple_students(): void
    {
        $studentA = Student::factory()->create();
        $studentB = Student::factory()->create();

        $this->actingAs($this->admin)->post('/admin/parents', [
            'name' => 'Parent One',
            'email' => 'parent.one@school.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'phone' => '01811111111',
            'occupation' => 'Engineer',
            'address' => 'Dhaka',
            'student_ids' => [$studentA->id, $studentB->id],
            'relations' => [
                $studentA->id => ParentRelation::Father->value,
                $studentB->id => ParentRelation::Mother->value,
            ],
        ])->assertRedirect('/admin/parents');

        $user = User::where('email', 'parent.one@school.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('parent'));

        $guardian = Guardian::where('user_id', $user->id)->first();
        $this->assertNotNull($guardian);
        $this->assertCount(2, $guardian->students);
        $this->assertSame(
            ParentRelation::Father,
            $guardian->students->firstWhere('id', $studentA->id)->pivot->relation
        );
        $this->assertSame(
            ParentRelation::Mother,
            $guardian->students->firstWhere('id', $studentB->id)->pivot->relation
        );
    }

    public function test_parent_can_link_multiple_students_with_default_relation(): void
    {
        $guardian = Guardian::factory()->create();
        $students = Student::factory()->count(3)->create();

        $this->actingAs($this->admin)->put("/admin/parents/{$guardian->id}", [
            'name' => $guardian->user->name,
            'email' => $guardian->user->email,
            'phone' => '01822222222',
            'occupation' => 'Teacher',
            'address' => 'Chittagong',
            'student_ids' => $students->pluck('id')->all(),
            'relation' => ParentRelation::Guardian->value,
        ])->assertRedirect('/admin/parents');

        $guardian->refresh();
        $this->assertCount(3, $guardian->students);
        foreach ($guardian->students as $student) {
            $this->assertSame(ParentRelation::Guardian, $student->pivot->relation);
        }
    }

    public function test_deleting_parent_keeps_user_account(): void
    {
        $guardian = Guardian::factory()->create();
        $userId = $guardian->user_id;

        $this->actingAs($this->admin)
            ->delete("/admin/parents/{$guardian->id}")
            ->assertRedirect('/admin/parents');

        $this->assertDatabaseMissing('parents', ['id' => $guardian->id]);
        $this->assertDatabaseHas('users', ['id' => $userId]);
    }

    public function test_teacher_cannot_access_admin_parent_routes(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/parents')->assertForbidden();
        $this->actingAs($teacher)->post('/admin/parents', [
            'name' => 'X', 'email' => 'x@test.com',
        ])->assertForbidden();
    }

    public function test_guardian_students_relationship(): void
    {
        $guardian = Guardian::factory()->create();
        $student = Student::factory()->create();
        $guardian->students()->attach($student->id, ['relation' => ParentRelation::Father->value]);

        $this->assertTrue($guardian->students->contains($student));
        $this->assertTrue($student->guardians->contains($guardian));
    }

    public function test_parent_may_view_only_linked_students(): void
    {
        $guardian = Guardian::factory()->create();
        $guardian->user->assignRole('parent');
        $linked = Student::factory()->create();
        $unlinked = Student::factory()->create();
        $guardian->students()->attach($linked->id, ['relation' => ParentRelation::Guardian->value]);

        $this->assertTrue($guardian->user->can('view', $linked));
        $this->assertFalse($guardian->user->can('view', $unlinked));
    }
}
