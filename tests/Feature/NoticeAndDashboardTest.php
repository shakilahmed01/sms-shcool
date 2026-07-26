<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Enums\NoticeAudience;
use App\Models\AcademicSession;
use App\Models\Admission;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoticeAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $teacher;

    private User $studentUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
        $this->teacher = User::factory()->create()->assignRole('teacher');
        $this->studentUser = User::factory()->create()->assignRole('student');

        $session = AcademicSession::factory()->current()->create();
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create();

        $student = Student::factory()->create(['user_id' => $this->studentUser->id]);
        StudentEnrollment::factory()->create([
            'student_id' => $student->id,
            'academic_session_id' => $session->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
            'status' => EnrollmentStatus::Active,
        ]);
    }

    public function test_admin_can_create_and_publish_notice_for_everyone(): void
    {
        $this->actingAs($this->admin)->post('/admin/notices', [
            'title' => 'Holiday Notice',
            'body' => 'School closed on Friday.',
            'audience' => NoticeAudience::All->value,
            'publish_now' => 1,
        ])->assertRedirect();

        $notice = Notice::firstOrFail();
        $this->assertTrue($notice->isPublished());
        $this->assertSame(NoticeAudience::All, $notice->audience);
    }

    public function test_role_targeted_notice_is_visible_only_to_that_role(): void
    {
        $this->actingAs($this->admin)->post('/admin/notices', [
            'title' => 'Teachers only',
            'body' => 'Staff meeting',
            'audience' => NoticeAudience::Role->value,
            'roles' => ['teacher'],
            'publish_now' => 1,
        ])->assertRedirect();

        $notice = Notice::firstOrFail();

        $this->actingAs($this->teacher)->get('/notices')->assertOk()->assertSee('Teachers only');
        $this->actingAs($this->teacher)->get('/notices/'.$notice->id)->assertOk();

        $this->actingAs($this->studentUser)->get('/notices')->assertOk()->assertDontSee('Teachers only');
        $this->actingAs($this->studentUser)->get('/notices/'.$notice->id)->assertForbidden();
    }

    public function test_teacher_cannot_manage_notices(): void
    {
        $this->actingAs($this->teacher)->get('/admin/notices')->assertForbidden();
        $this->actingAs($this->teacher)->post('/admin/notices', [
            'title' => 'X',
            'body' => 'Y',
            'audience' => 'all',
            'publish_now' => 1,
        ])->assertForbidden();
    }

    public function test_admin_dashboard_shows_pending_admissions_stat(): void
    {
        Admission::factory()->count(2)->create(['status' => 'pending']);

        $this->actingAs($this->admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Admin Dashboard')
            ->assertSee('Pending admissions');
    }

    public function test_student_dashboard_renders_family_view(): void
    {
        $this->actingAs($this->admin)->post('/admin/notices', [
            'title' => 'All students',
            'body' => 'Welcome back',
            'audience' => NoticeAudience::All->value,
            'publish_now' => 1,
        ]);

        $this->actingAs($this->studentUser)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Student Dashboard')
            ->assertSee('Fees due')
            ->assertSee('All students');
    }

    public function test_accountant_dashboard_renders(): void
    {
        $accountant = User::factory()->create()->assignRole('accountant');

        $this->actingAs($accountant)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Accountant Dashboard')
            ->assertSee('Total dues');
    }
}
