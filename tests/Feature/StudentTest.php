<?php

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_can_create_student_without_account(): void
    {
        $this->actingAs($this->admin)->post('/admin/students', [
            'admission_no' => 'ADM9001',
            'first_name' => 'Ali',
            'last_name' => 'Khan',
            'dob' => '2012-05-01',
            'gender' => Gender::Male->value,
            'blood_group' => 'A+',
            'address' => 'Dhaka',
            'status' => StudentStatus::Active->value,
        ])->assertRedirect('/admin/students');

        $this->assertDatabaseHas('students', [
            'admission_no' => 'ADM9001',
            'first_name' => 'Ali',
            'user_id' => null,
        ]);
    }

    public function test_admin_can_create_student_with_optional_user_account(): void
    {
        $this->actingAs($this->admin)->post('/admin/students', [
            'admission_no' => 'ADM9002',
            'first_name' => 'Sara',
            'last_name' => 'Islam',
            'status' => StudentStatus::Active->value,
            'email' => 'sara.student@school.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/admin/students');

        $user = User::where('email', 'sara.student@school.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('student'));
        $this->assertDatabaseHas('students', [
            'admission_no' => 'ADM9002',
            'user_id' => $user->id,
        ]);
    }

    public function test_admission_no_must_be_unique(): void
    {
        Student::factory()->create(['admission_no' => 'ADM9001']);

        $this->actingAs($this->admin)->post('/admin/students', [
            'admission_no' => 'ADM9001',
            'first_name' => 'Dup',
            'last_name' => 'Student',
            'status' => StudentStatus::Active->value,
        ])->assertSessionHasErrors('admission_no');
    }

    public function test_student_photo_is_stored_on_public_disk(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->post('/admin/students', [
            'admission_no' => 'ADM9003',
            'first_name' => 'Photo',
            'last_name' => 'Kid',
            'status' => StudentStatus::Active->value,
            'photo' => UploadedFile::fake()->image('portrait.jpg'),
        ])->assertRedirect('/admin/students');

        $student = Student::where('admission_no', 'ADM9003')->first();
        $this->assertNotNull($student->photo);
        Storage::disk('public')->assertExists($student->photo);
    }

    public function test_student_delete_is_soft_delete_and_keeps_user(): void
    {
        $student = Student::factory()->withUser()->create();
        $userId = $student->user_id;

        $this->actingAs($this->admin)
            ->delete("/admin/students/{$student->id}")
            ->assertRedirect('/admin/students');

        $this->assertSoftDeleted('students', ['id' => $student->id]);
        $this->assertDatabaseHas('users', ['id' => $userId]);
    }

    public function test_admin_can_update_student_and_linked_user(): void
    {
        $student = Student::factory()->withUser()->create(['admission_no' => 'ADM9004']);

        $this->actingAs($this->admin)->put("/admin/students/{$student->id}", [
            'admission_no' => 'ADM9004',
            'first_name' => 'Updated',
            'last_name' => 'Name',
            'status' => StudentStatus::Inactive->value,
            'email' => $student->user->email,
            'name' => 'Updated Name',
        ])->assertRedirect('/admin/students');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'first_name' => 'Updated',
            'status' => StudentStatus::Inactive->value,
        ]);
        $this->assertDatabaseHas('users', ['id' => $student->user_id, 'name' => 'Updated Name']);
    }

    public function test_teacher_cannot_manage_students_via_admin_routes(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->actingAs($teacher)->get('/admin/students')->assertForbidden();
        $this->actingAs($teacher)->post('/admin/students', [
            'admission_no' => 'X', 'first_name' => 'A', 'last_name' => 'B', 'status' => 'active',
        ])->assertForbidden();
    }

    public function test_student_belongs_to_optional_user(): void
    {
        $student = Student::factory()->withUser()->create();

        $this->assertInstanceOf(User::class, $student->user);
        $this->assertTrue($student->user->student->is($student));
    }
}
