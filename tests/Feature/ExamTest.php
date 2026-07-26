<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Models\AcademicSession;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\Grade;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\GradeSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $teacher;

    private AcademicSession $session;

    private SchoolClass $class;

    private Subject $subject;

    private StudentEnrollment $enrollment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(GradeSeeder::class);

        $this->admin = User::factory()->create()->assignRole('admin');
        $this->teacher = User::factory()->create()->assignRole('teacher');

        $this->session = AcademicSession::factory()->current()->create();
        $this->class = SchoolClass::factory()->create();
        $this->subject = Subject::factory()->create();

        $this->enrollment = StudentEnrollment::factory()->create([
            'student_id' => Student::factory()->create()->id,
            'academic_session_id' => $this->session->id,
            'class_id' => $this->class->id,
            'status' => EnrollmentStatus::Active,
        ]);
    }

    public function test_admin_can_create_exam_and_schedule(): void
    {
        $this->actingAs($this->admin)->post('/admin/exams', [
            'academic_session_id' => $this->session->id,
            'name' => 'Midterm 2026',
            'start_date' => '2026-08-01',
            'end_date' => '2026-08-10',
        ])->assertRedirect();

        $exam = Exam::firstOrFail();
        $this->assertSame(ExamStatus::Draft, $exam->status);

        $this->actingAs($this->admin)->post("/admin/exams/{$exam->id}/schedules", [
            'class_id' => $this->class->id,
            'subject_id' => $this->subject->id,
            'exam_date' => '2026-08-02',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'full_marks' => 100,
            'pass_marks' => 33,
        ])->assertRedirect(route('admin.exams.show', $exam));

        $this->assertDatabaseHas('exam_schedules', [
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->subject->id,
            'full_marks' => 100,
        ]);
    }

    public function test_teacher_cannot_manage_exams_but_can_view(): void
    {
        $exam = Exam::factory()->create(['academic_session_id' => $this->session->id]);

        $this->actingAs($this->teacher)->get('/admin/exams')->assertOk();
        $this->actingAs($this->teacher)->get('/admin/exams/create')->assertForbidden();
        $this->actingAs($this->teacher)->post('/admin/exams', [
            'academic_session_id' => $this->session->id,
            'name' => 'X',
            'start_date' => '2026-08-01',
            'end_date' => '2026-08-02',
        ])->assertForbidden();
        $this->actingAs($this->teacher)->get("/admin/exams/{$exam->id}")->assertOk();
    }

    public function test_marks_cannot_exceed_full_marks(): void
    {
        $exam = Exam::factory()->active()->create(['academic_session_id' => $this->session->id]);
        $schedule = ExamSchedule::factory()->create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->subject->id,
            'full_marks' => 50,
            'pass_marks' => 20,
        ]);

        $this->actingAs($this->teacher)->put("/admin/exams/{$exam->id}/schedules/{$schedule->id}/marks", [
            'records' => [
                [
                    'enrollment_id' => $this->enrollment->id,
                    'marks_obtained' => 55,
                ],
            ],
        ])->assertSessionHasErrors();

        $this->assertDatabaseCount('marks', 0);
    }

    public function test_teacher_can_enter_marks_on_active_exam_and_grade_is_assigned(): void
    {
        $exam = Exam::factory()->active()->create(['academic_session_id' => $this->session->id]);
        $schedule = ExamSchedule::factory()->create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->subject->id,
            'full_marks' => 100,
            'pass_marks' => 33,
        ]);

        $this->actingAs($this->teacher)->put("/admin/exams/{$exam->id}/schedules/{$schedule->id}/marks", [
            'records' => [
                [
                    'enrollment_id' => $this->enrollment->id,
                    'marks_obtained' => 85,
                    'remarks' => 'Good',
                ],
            ],
        ])->assertRedirect();

        $mark = Mark::firstOrFail();
        $this->assertEquals(85, (float) $mark->marks_obtained);
        $this->assertSame('A+', $mark->grade);
        $this->assertSame($this->teacher->id, $mark->entered_by);
    }

    public function test_teacher_cannot_publish_results_but_admin_can(): void
    {
        $exam = Exam::factory()->active()->create(['academic_session_id' => $this->session->id]);
        ExamSchedule::factory()->create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->subject->id,
        ]);

        $this->actingAs($this->teacher)->post("/admin/exams/{$exam->id}/publish")->assertForbidden();

        $this->actingAs($this->admin)->post("/admin/exams/{$exam->id}/publish")->assertRedirect();
        $this->assertSame(ExamStatus::Published, $exam->fresh()->status);
    }

    public function test_cannot_enter_marks_unless_exam_is_active(): void
    {
        $exam = Exam::factory()->create([
            'academic_session_id' => $this->session->id,
            'status' => ExamStatus::Draft,
        ]);
        $schedule = ExamSchedule::factory()->create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->subject->id,
        ]);

        $this->actingAs($this->admin)->put("/admin/exams/{$exam->id}/schedules/{$schedule->id}/marks", [
            'records' => [
                ['enrollment_id' => $this->enrollment->id, 'marks_obtained' => 40],
            ],
        ])->assertSessionHasErrors();
    }

    public function test_report_card_pdf_downloads_for_published_exam(): void
    {
        $exam = Exam::factory()->published()->create([
            'academic_session_id' => $this->session->id,
            'published_by' => $this->admin->id,
        ]);
        $schedule = ExamSchedule::factory()->create([
            'exam_id' => $exam->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->subject->id,
            'full_marks' => 100,
        ]);
        Mark::factory()->create([
            'exam_schedule_id' => $schedule->id,
            'enrollment_id' => $this->enrollment->id,
            'marks_obtained' => 72,
            'grade' => 'A',
        ]);

        $this->actingAs($this->admin)
            ->get("/admin/results/{$exam->id}/enrollments/{$this->enrollment->id}/report-card.pdf")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_activate_requires_schedule(): void
    {
        $exam = Exam::factory()->create(['academic_session_id' => $this->session->id]);

        $this->actingAs($this->admin)
            ->post("/admin/exams/{$exam->id}/activate")
            ->assertSessionHasErrors();

        $this->assertSame(ExamStatus::Draft, $exam->fresh()->status);
    }

    public function test_grade_scale_is_seeded(): void
    {
        $this->assertTrue(Grade::where('name', 'A+')->exists());
        $this->assertTrue(Grade::where('name', 'F')->exists());
    }
}
