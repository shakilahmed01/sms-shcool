<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\InvoiceStatus;
use App\Exports\ArrayExport;
use App\Models\Admission;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\SchoolSetting;
use App\Models\StudentEnrollment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportService
{
    public function __construct(
        private readonly AttendanceService $attendance,
        private readonly GradeService $grades,
    ) {}

    /**
     * @return array{
     *     rows: Collection<int, StudentEnrollment>,
     *     session_id: int,
     *     class_id: int,
     *     section_id: ?int
     * }
     */
    public function studentList(int $sessionId, int $classId, ?int $sectionId = null): array
    {
        $rows = StudentEnrollment::query()
            ->with(['student', 'schoolClass', 'section', 'academicSession'])
            ->where('academic_session_id', $sessionId)
            ->where('class_id', $classId)
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->where('status', EnrollmentStatus::Active)
            ->orderBy('section_id')
            ->orderBy('roll_no')
            ->get();

        return [
            'rows' => $rows,
            'session_id' => $sessionId,
            'class_id' => $classId,
            'section_id' => $sectionId,
            'school' => SchoolSetting::current(),
        ];
    }

    /**
     * @return array{headings: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function studentListSheet(array $report): array
    {
        $headings = ['Roll', 'Admission No', 'Name', 'Gender', 'Class', 'Section', 'Status', 'DOB'];
        $rows = $report['rows']->map(fn (StudentEnrollment $e) => [
            $e->roll_no,
            $e->student->admission_no,
            $e->student->full_name,
            $e->student->gender?->value,
            $e->schoolClass->name,
            $e->section->name,
            $e->status->value,
            $e->student->dob?->format('Y-m-d'),
        ])->all();

        return compact('headings', 'rows');
    }

    /**
     * Attendance register reuses the monthly attendance matrix.
     *
     * @return array{
     *     month: Carbon,
     *     students: Collection,
     *     days: list<string>,
     *     school: SchoolSetting,
     *     class_id: int,
     *     section_id: int,
     *     session_id: int
     * }
     */
    public function attendanceRegister(string $month, int $sessionId, int $classId, int $sectionId): array
    {
        $report = $this->attendance->monthlyReport($month, $sessionId, $classId, $sectionId);

        return array_merge($report, [
            'school' => SchoolSetting::current(),
            'class_id' => $classId,
            'section_id' => $sectionId,
            'session_id' => $sessionId,
        ]);
    }

    /**
     * @return array{headings: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function attendanceRegisterSheet(array $report): array
    {
        $dayLabels = collect($report['days'])->map(
            fn (string $d) => Carbon::parse($d)->format('d')
        )->all();

        $headings = array_merge(['Roll', 'Name'], $dayLabels, ['Present', 'Absent', 'Late', 'Excused', '%']);

        $rows = $report['students']->map(function (array $row) use ($report) {
            $cells = [
                $row['enrollment']->roll_no,
                $row['enrollment']->student->full_name,
            ];

            foreach ($report['days'] as $day) {
                $att = $row['by_date']->get($day);
                $cells[] = $att ? strtoupper(substr($att->status->value, 0, 1)) : '';
            }

            $cells[] = $row['counts']['present'];
            $cells[] = $row['counts']['absent'];
            $cells[] = $row['counts']['late'];
            $cells[] = $row['counts']['excused'];
            $cells[] = $row['percent'];

            return $cells;
        })->all();

        return compact('headings', 'rows');
    }

    /**
     * @return array{
     *     period: string,
     *     from: Carbon,
     *     to: Carbon,
     *     payments: Collection<int, Payment>,
     *     total: float,
     *     school: SchoolSetting
     * }
     */
    public function feeCollection(string $period, string $dateOrMonth): array
    {
        if ($period === 'daily') {
            $from = Carbon::parse($dateOrMonth)->startOfDay();
            $to = (clone $from)->endOfDay();
        } elseif ($period === 'monthly') {
            $from = Carbon::parse($dateOrMonth.'-01')->startOfMonth();
            $to = (clone $from)->endOfMonth();
        } else {
            throw ValidationException::withMessages([
                'period' => 'Period must be daily or monthly.',
            ]);
        }

        $payments = Payment::query()
            ->with([
                'invoice.enrollment.student',
                'invoice.enrollment.schoolClass',
                'invoice.enrollment.section',
                'receiver',
            ])
            ->whereBetween('paid_at', [$from, $to])
            ->orderBy('paid_at')
            ->get();

        return [
            'period' => $period,
            'from' => $from,
            'to' => $to,
            'payments' => $payments,
            'total' => (float) $payments->sum('amount'),
            'school' => SchoolSetting::current(),
        ];
    }

    /**
     * @return array{headings: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function feeCollectionSheet(array $report): array
    {
        $headings = ['Paid At', 'Receipt/Invoice', 'Student', 'Class', 'Amount', 'Method', 'Received By', 'Ref'];
        $rows = $report['payments']->map(fn (Payment $p) => [
            $p->paid_at?->format('Y-m-d H:i'),
            $p->invoice?->invoice_no,
            $p->invoice?->enrollment?->student?->full_name,
            optional($p->invoice?->enrollment, fn ($e) => $e->schoolClass->name.'-'.$e->section->name),
            (float) $p->amount,
            $p->method?->label(),
            $p->receiver?->name,
            $p->transaction_ref,
        ])->all();

        return compact('headings', 'rows');
    }

    /**
     * @return array{
     *     invoices: Collection<int, Invoice>,
     *     total_due: float,
     *     session_id: ?int,
     *     class_id: ?int,
     *     school: SchoolSetting
     * }
     */
    public function feeDefaulters(?int $sessionId = null, ?int $classId = null): array
    {
        $invoices = Invoice::query()
            ->with(['enrollment.student', 'enrollment.schoolClass', 'enrollment.section', 'enrollment.academicSession'])
            ->whereIn('status', [InvoiceStatus::Unpaid, InvoiceStatus::Partial])
            ->where(function ($q) {
                $q->whereNull('due_date')->orWhereDate('due_date', '<', now()->toDateString());
            })
            ->whereHas('enrollment', function ($q) use ($sessionId, $classId) {
                if ($sessionId) {
                    $q->where('academic_session_id', $sessionId);
                }
                if ($classId) {
                    $q->where('class_id', $classId);
                }
            })
            ->orderByDesc('due')
            ->get();

        return [
            'invoices' => $invoices,
            'total_due' => (float) $invoices->sum('due'),
            'session_id' => $sessionId,
            'class_id' => $classId,
            'school' => SchoolSetting::current(),
        ];
    }

    /**
     * @return array{headings: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function feeDefaultersSheet(array $report): array
    {
        $headings = ['Invoice', 'Student', 'Admission No', 'Class', 'Session', 'Total', 'Paid', 'Due', 'Due Date', 'Status'];
        $rows = $report['invoices']->map(fn (Invoice $i) => [
            $i->invoice_no,
            $i->enrollment->student->full_name,
            $i->enrollment->student->admission_no,
            $i->enrollment->schoolClass->name.'-'.$i->enrollment->section->name,
            $i->enrollment->academicSession->name,
            (float) $i->total,
            (float) $i->paid,
            (float) $i->due,
            $i->due_date?->format('Y-m-d'),
            $i->status->value,
        ])->all();

        return compact('headings', 'rows');
    }

    /**
     * Class marksheet for an exam.
     *
     * @return array{
     *     exam: Exam,
     *     schedules: Collection<int, ExamSchedule>,
     *     students: Collection<int, array{
     *         enrollment: StudentEnrollment,
     *         marks: array<int, float|null>,
     *         total_obtained: float,
     *         total_full: float,
     *         percent: float,
     *         grade: ?string
     *     }>,
     *     class_id: int,
     *     section_id: ?int,
     *     school: SchoolSetting
     * }
     */
    public function marksheet(int $examId, int $classId, ?int $sectionId = null): array
    {
        $exam = Exam::query()->with('academicSession')->findOrFail($examId);

        $schedules = ExamSchedule::query()
            ->with('subject')
            ->where('exam_id', $exam->id)
            ->where('class_id', $classId)
            ->orderBy('exam_date')
            ->orderBy('id')
            ->get();

        $enrollments = StudentEnrollment::query()
            ->with(['student', 'schoolClass', 'section'])
            ->where('academic_session_id', $exam->academic_session_id)
            ->where('class_id', $classId)
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->where('status', EnrollmentStatus::Active)
            ->orderBy('section_id')
            ->orderBy('roll_no')
            ->get();

        $marksByEnrollment = \App\Models\Mark::query()
            ->whereIn('exam_schedule_id', $schedules->pluck('id'))
            ->whereIn('enrollment_id', $enrollments->pluck('id'))
            ->get()
            ->groupBy('enrollment_id');

        $totalFull = (float) $schedules->sum(fn (ExamSchedule $s) => (float) $s->full_marks);

        $students = $enrollments->map(function (StudentEnrollment $enrollment) use ($schedules, $marksByEnrollment, $totalFull) {
            $markRows = $marksByEnrollment->get($enrollment->id, collect())->keyBy('exam_schedule_id');
            $marks = [];
            $totalObtained = 0.0;

            foreach ($schedules as $schedule) {
                $mark = $markRows->get($schedule->id);
                $value = $mark ? (float) $mark->marks_obtained : null;
                $marks[$schedule->id] = $value;
                $totalObtained += $value ?? 0;
            }

            $percent = $totalFull > 0 ? round(($totalObtained / $totalFull) * 100, 2) : 0.0;

            return [
                'enrollment' => $enrollment,
                'marks' => $marks,
                'total_obtained' => $totalObtained,
                'total_full' => $totalFull,
                'percent' => $percent,
                'grade' => $this->grades->resolveForPercentage($percent)?->name,
            ];
        });

        return [
            'exam' => $exam,
            'schedules' => $schedules,
            'students' => $students,
            'class_id' => $classId,
            'section_id' => $sectionId,
            'school' => SchoolSetting::current(),
        ];
    }

    /**
     * @return array{headings: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function marksheetSheet(array $report): array
    {
        $subjectHeads = $report['schedules']->map(fn (ExamSchedule $s) => $s->subject->code ?: $s->subject->name)->all();
        $headings = array_merge(['Roll', 'Name', 'Section'], $subjectHeads, ['Total', '%', 'Grade']);

        $rows = $report['students']->map(function (array $row) use ($report) {
            $cells = [
                $row['enrollment']->roll_no,
                $row['enrollment']->student->full_name,
                $row['enrollment']->section->name,
            ];

            foreach ($report['schedules'] as $schedule) {
                $cells[] = $row['marks'][$schedule->id] ?? '';
            }

            $cells[] = $row['total_obtained'];
            $cells[] = $row['percent'];
            $cells[] = $row['grade'];

            return $cells;
        })->all();

        return compact('headings', 'rows');
    }

    /**
     * @return array{
     *     rows: Collection<int, Admission>,
     *     session_id: ?int,
     *     status: ?string,
     *     class_id: ?int,
     *     school: SchoolSetting
     * }
     */
    public function admissionRegister(?int $sessionId = null, ?string $status = null, ?int $classId = null): array
    {
        $rows = Admission::query()
            ->with(['appliedClass', 'academicSession', 'reviewer'])
            ->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($classId, fn ($q) => $q->where('applied_class_id', $classId))
            ->orderByDesc('created_at')
            ->get();

        return [
            'rows' => $rows,
            'session_id' => $sessionId,
            'status' => $status,
            'class_id' => $classId,
            'school' => SchoolSetting::current(),
        ];
    }

    /**
     * @return array{headings: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function admissionRegisterSheet(array $report): array
    {
        $headings = ['Application No', 'Name', 'DOB', 'Gender', 'Applied Class', 'Session', 'Status', 'Reviewed At', 'Notes'];
        $rows = $report['rows']->map(fn (Admission $a) => [
            $a->application_no,
            $a->full_name,
            $a->dob?->format('Y-m-d'),
            $a->gender?->value,
            $a->appliedClass?->name,
            $a->academicSession?->name,
            $a->status->value,
            $a->reviewed_at?->format('Y-m-d H:i'),
            $a->notes,
        ])->all();

        return compact('headings', 'rows');
    }

    public function downloadExcel(array $sheet, string $filename): BinaryFileResponse
    {
        return Excel::download(new ArrayExport($sheet['headings'], $sheet['rows']), $filename);
    }

    public function downloadPdf(string $view, array $data, string $filename, string $paper = 'a4', string $orientation = 'portrait'): Response
    {
        return Pdf::loadView($view, $data)
            ->setPaper($paper, $orientation)
            ->download($filename);
    }
}
