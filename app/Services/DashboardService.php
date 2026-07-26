<?php

namespace App\Services;

use App\Enums\AdmissionStatus;
use App\Enums\AttendanceStatus;
use App\Enums\DayOfWeek;
use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Enums\InvoiceStatus;
use App\Models\Admission;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Invoice;
use App\Models\Notice;
use App\Models\Payment;
use App\Models\StudentEnrollment;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(private readonly NoticeService $notices) {}

    /**
     * @return array<string, mixed>
     */
    public function forUser(User $user): array
    {
        return match (true) {
            $user->hasAnyRole(['super_admin', 'admin']) => [
                'role' => 'admin',
                'view' => 'dashboard.admin',
                'data' => $this->admin(),
            ],
            $user->hasRole('teacher') => [
                'role' => 'teacher',
                'view' => 'dashboard.teacher',
                'data' => $this->teacher($user),
            ],
            $user->hasRole('accountant') => [
                'role' => 'accountant',
                'view' => 'dashboard.accountant',
                'data' => $this->accountant($user),
            ],
            $user->hasRole('student') => [
                'role' => 'student',
                'view' => 'dashboard.family',
                'data' => $this->student($user),
            ],
            $user->hasRole('parent') => [
                'role' => 'parent',
                'view' => 'dashboard.family',
                'data' => $this->parent($user),
            ],
            default => [
                'role' => 'default',
                'view' => 'dashboard.default',
                'data' => ['notices' => $this->notices->visibleFor($user, 5)],
            ],
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function admin(): array
    {
        $today = now()->toDateString();

        $attendanceToday = Attendance::query()->whereDate('date', $today)->get();
        $marked = $attendanceToday->count();
        $presentLike = $attendanceToday->filter(
            fn (Attendance $a) => in_array($a->status, [AttendanceStatus::Present, AttendanceStatus::Late], true)
        )->count();

        return [
            'pending_admissions' => Admission::query()->where('status', AdmissionStatus::Pending)->count(),
            'fees_collected_today' => (float) Payment::query()->whereDate('paid_at', $today)->sum('amount'),
            'attendance_percent' => $marked > 0 ? round(($presentLike / $marked) * 100, 1) : null,
            'attendance_marked' => $marked,
            'upcoming_exams' => Exam::query()
                ->with('academicSession')
                ->whereIn('status', [ExamStatus::Draft, ExamStatus::Active])
                ->whereDate('end_date', '>=', $today)
                ->orderBy('start_date')
                ->limit(5)
                ->get(),
            'open_invoices' => Invoice::query()
                ->whereIn('status', [InvoiceStatus::Unpaid, InvoiceStatus::Partial])
                ->count(),
            'notices' => Notice::query()->with('creator')->latest()->limit(5)->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function teacher(User $user): array
    {
        $teacher = $user->teacher;
        $today = DayOfWeek::tryFrom(strtolower(now()->format('l')));

        $timetableToday = collect();
        $classes = collect();

        if ($teacher && $today) {
            $timetableToday = Timetable::query()
                ->with(['schoolClass', 'section', 'subject', 'period'])
                ->where('teacher_id', $teacher->id)
                ->where('day_of_week', $today)
                ->orderBy('period_id')
                ->get();

            $classes = $timetableToday
                ->map(fn (Timetable $t) => $t->schoolClass->name.'-'.$t->section->name)
                ->unique()
                ->values();
        }

        $pendingAttendance = 0;
        if ($teacher && $today) {
            foreach ($timetableToday->unique(fn (Timetable $t) => $t->class_id.'-'.$t->section_id.'-'.$t->academic_session_id) as $slot) {
                $enrollmentIds = StudentEnrollment::query()
                    ->where('class_id', $slot->class_id)
                    ->where('section_id', $slot->section_id)
                    ->where('academic_session_id', $slot->academic_session_id)
                    ->where('status', EnrollmentStatus::Active)
                    ->pluck('id');

                if ($enrollmentIds->isEmpty()) {
                    continue;
                }

                $marked = Attendance::query()
                    ->whereIn('enrollment_id', $enrollmentIds)
                    ->whereDate('date', now()->toDateString())
                    ->count();

                if ($marked < $enrollmentIds->count()) {
                    $pendingAttendance++;
                }
            }
        }

        return [
            'classes' => $classes,
            'timetable_today' => $timetableToday,
            'pending_attendance_groups' => $pendingAttendance,
            'notices' => $this->notices->visibleFor($user, 5),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function accountant(User $user): array
    {
        $today = now()->toDateString();

        return [
            'total_dues' => (float) Invoice::query()
                ->whereIn('status', [InvoiceStatus::Unpaid, InvoiceStatus::Partial])
                ->sum('due'),
            'collections_today' => (float) Payment::query()->whereDate('paid_at', $today)->sum('amount'),
            'collections_month' => (float) Payment::query()
                ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('amount'),
            'defaulters' => Invoice::query()
                ->with(['enrollment.student', 'enrollment.schoolClass', 'enrollment.section'])
                ->whereIn('status', [InvoiceStatus::Unpaid, InvoiceStatus::Partial])
                ->where(function ($q) {
                    $q->whereNull('due_date')->orWhereDate('due_date', '<', now()->toDateString());
                })
                ->orderByDesc('due')
                ->limit(10)
                ->get(),
            'notices' => $this->notices->visibleFor($user, 5),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function student(User $user): array
    {
        $student = $user->student;
        $enrollments = $student
            ? $student->enrollments()->with(['schoolClass', 'section', 'academicSession'])->where('status', EnrollmentStatus::Active)->get()
            : collect();

        return $this->familyPayload($user, $enrollments, $student?->full_name);
    }

    /**
     * @return array<string, mixed>
     */
    private function parent(User $user): array
    {
        $guardian = $user->guardian;
        $students = $guardian?->students ?? collect();
        $enrollments = StudentEnrollment::query()
            ->with(['student', 'schoolClass', 'section', 'academicSession'])
            ->whereIn('student_id', $students->pluck('id'))
            ->where('status', EnrollmentStatus::Active)
            ->get();

        return $this->familyPayload($user, $enrollments, $guardian?->user?->name);
    }

    /**
     * @param  Collection<int, StudentEnrollment>  $enrollments
     * @return array<string, mixed>
     */
    private function familyPayload(User $user, Collection $enrollments, ?string $label): array
    {
        $enrollmentIds = $enrollments->pluck('id');

        $feesDue = Invoice::query()
            ->with(['enrollment.student'])
            ->whereIn('enrollment_id', $enrollmentIds)
            ->whereIn('status', [InvoiceStatus::Unpaid, InvoiceStatus::Partial])
            ->orderBy('due_date')
            ->get();

        $publishedExams = Exam::query()
            ->with('academicSession')
            ->where('status', ExamStatus::Published)
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        $from = now()->subDays(30)->toDateString();
        $attendanceRows = Attendance::query()
            ->whereIn('enrollment_id', $enrollmentIds)
            ->whereDate('date', '>=', $from)
            ->get();
        $marked = $attendanceRows->count();
        $presentLike = $attendanceRows->filter(
            fn (Attendance $a) => in_array($a->status, [AttendanceStatus::Present, AttendanceStatus::Late], true)
        )->count();

        return [
            'label' => $label,
            'enrollments' => $enrollments,
            'fees_due' => $feesDue,
            'fees_due_total' => (float) $feesDue->sum('due'),
            'published_exams' => $publishedExams,
            'attendance_percent' => $marked > 0 ? round(($presentLike / $marked) * 100, 1) : null,
            'attendance_marked' => $marked,
            'notices' => $this->notices->visibleFor($user, 5),
        ];
    }
}
