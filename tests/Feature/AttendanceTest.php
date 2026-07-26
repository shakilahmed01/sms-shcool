<?php

namespace Tests\Feature;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentStatus;
use App\Models\AcademicSession;
use App\Models\Attendance;
use App\Models\ClassSection;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $teacher;

    private AcademicSession $session;

    private SchoolClass $class;

    private Section $section;

    private StudentEnrollment $enrollmentA;

    private StudentEnrollment $enrollmentB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
        $this->teacher = User::factory()->create()->assignRole('teacher');

        $this->session = AcademicSession::factory()->current()->create();
        $this->class = SchoolClass::factory()->create();
        $this->section = Section::factory()->create();

        ClassSection::factory()->create([
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'academic_session_id' => $this->session->id,
        ]);

        $this->enrollmentA = StudentEnrollment::factory()->create([
            'student_id' => Student::factory()->create()->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '1',
            'status' => EnrollmentStatus::Active,
        ]);

        $this->enrollmentB = StudentEnrollment::factory()->create([
            'student_id' => Student::factory()->create()->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'roll_no' => '2',
            'status' => EnrollmentStatus::Active,
        ]);
    }

    public function test_admin_and_teacher_can_open_mark_page(): void
    {
        $this->actingAs($this->admin)->get('/admin/attendance/mark')->assertOk();
        $this->actingAs($this->teacher)->get('/admin/attendance/mark')->assertOk();
    }

    public function test_teacher_can_bulk_mark_attendance_for_class(): void
    {
        $date = now()->toDateString();

        $this->actingAs($this->teacher)->post('/admin/attendance/mark', [
            'date' => $date,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'records' => [
                [
                    'enrollment_id' => $this->enrollmentA->id,
                    'status' => AttendanceStatus::Present->value,
                ],
                [
                    'enrollment_id' => $this->enrollmentB->id,
                    'status' => AttendanceStatus::Absent->value,
                    'remarks' => 'Sick',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'enrollment_id' => $this->enrollmentA->id,
            'date' => $date,
            'status' => AttendanceStatus::Present->value,
            'marked_by' => $this->teacher->id,
        ]);
        $this->assertDatabaseHas('attendances', [
            'enrollment_id' => $this->enrollmentB->id,
            'date' => $date,
            'status' => AttendanceStatus::Absent->value,
            'remarks' => 'Sick',
        ]);
    }

    public function test_attendance_is_unique_per_enrollment_and_date_and_can_be_updated(): void
    {
        $date = now()->toDateString();

        Attendance::factory()->create([
            'enrollment_id' => $this->enrollmentA->id,
            'date' => $date,
            'status' => AttendanceStatus::Present,
            'marked_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)->post('/admin/attendance/mark', [
            'date' => $date,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'records' => [
                [
                    'enrollment_id' => $this->enrollmentA->id,
                    'status' => AttendanceStatus::Late->value,
                    'remarks' => 'Came late',
                ],
            ],
        ])->assertRedirect();

        $this->assertSame(1, Attendance::where('enrollment_id', $this->enrollmentA->id)->whereDate('date', $date)->count());
        $this->assertDatabaseHas('attendances', [
            'enrollment_id' => $this->enrollmentA->id,
            'date' => $date,
            'status' => AttendanceStatus::Late->value,
            'remarks' => 'Came late',
        ]);
    }

    public function test_cannot_mark_enrollment_from_another_class(): void
    {
        $otherClass = SchoolClass::factory()->create();
        ClassSection::factory()->create([
            'class_id' => $otherClass->id,
            'section_id' => $this->section->id,
            'academic_session_id' => $this->session->id,
        ]);

        $this->actingAs($this->admin)->post('/admin/attendance/mark', [
            'date' => now()->toDateString(),
            'academic_session_id' => $this->session->id,
            'class_id' => $otherClass->id,
            'section_id' => $this->section->id,
            'records' => [
                [
                    'enrollment_id' => $this->enrollmentA->id,
                    'status' => AttendanceStatus::Present->value,
                ],
            ],
        ])->assertSessionHasErrors('records');

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_daily_monthly_and_student_reports_are_available(): void
    {
        $date = now()->toDateString();

        Attendance::factory()->create([
            'enrollment_id' => $this->enrollmentA->id,
            'date' => $date,
            'status' => AttendanceStatus::Present,
            'marked_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/attendance/reports/daily?date='.$date)
            ->assertOk()
            ->assertSee($this->enrollmentA->student->full_name);

        $this->actingAs($this->teacher)
            ->get('/admin/attendance/reports/monthly?month='.now()->format('Y-m')
                .'&academic_session_id='.$this->session->id
                .'&class_id='.$this->class->id
                .'&section_id='.$this->section->id)
            ->assertOk()
            ->assertSee($this->enrollmentA->student->full_name);

        $this->actingAs($this->admin)
            ->get('/admin/attendance/reports/student?enrollment_id='.$this->enrollmentA->id)
            ->assertOk()
            ->assertSee($this->enrollmentA->student->admission_no);
    }

    public function test_teacher_cannot_delete_attendance_but_admin_can(): void
    {
        $attendance = Attendance::factory()->create([
            'enrollment_id' => $this->enrollmentA->id,
            'date' => now()->toDateString(),
            'marked_by' => $this->teacher->id,
        ]);

        $this->actingAs($this->teacher)
            ->delete("/admin/attendance/{$attendance->id}")
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->delete("/admin/attendance/{$attendance->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('attendances', ['id' => $attendance->id]);
    }

    public function test_student_role_cannot_access_attendance_admin_routes(): void
    {
        $student = User::factory()->create()->assignRole('student');

        $this->actingAs($student)->get('/admin/attendance')->assertForbidden();
        $this->actingAs($student)->get('/admin/attendance/mark')->assertForbidden();
        $this->actingAs($student)->post('/admin/attendance/mark', [])->assertForbidden();
    }

    public function test_future_dates_are_rejected(): void
    {
        $this->actingAs($this->admin)->post('/admin/attendance/mark', [
            'date' => now()->addDay()->toDateString(),
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'records' => [
                [
                    'enrollment_id' => $this->enrollmentA->id,
                    'status' => AttendanceStatus::Present->value,
                ],
            ],
        ])->assertSessionHasErrors('date');
    }
}
