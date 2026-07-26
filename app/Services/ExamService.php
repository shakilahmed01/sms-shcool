<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\Mark;
use App\Models\StudentEnrollment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExamService
{
    public function __construct(private readonly GradeService $grades) {}

    /**
     * @param  array{academic_session_id: int, name: string, start_date: string, end_date: string}  $data
     */
    public function createExam(array $data): Exam
    {
        $this->assertDateRange($data['start_date'], $data['end_date']);

        return Exam::create([
            ...$data,
            'status' => ExamStatus::Draft,
        ]);
    }

    /**
     * @param  array{academic_session_id: int, name: string, start_date: string, end_date: string}  $data
     */
    public function updateExam(Exam $exam, array $data): Exam
    {
        if ($exam->isPublished()) {
            throw ValidationException::withMessages([
                'exam' => 'Published exams cannot be edited. Unpublish first.',
            ]);
        }

        $this->assertDateRange($data['start_date'], $data['end_date']);
        $exam->update($data);

        return $exam->refresh();
    }

    public function deleteExam(Exam $exam): void
    {
        if ($exam->isPublished()) {
            throw ValidationException::withMessages([
                'exam' => 'Published exams cannot be deleted. Unpublish first.',
            ]);
        }

        $exam->delete();
    }

    public function activate(Exam $exam): Exam
    {
        if ($exam->isPublished()) {
            throw ValidationException::withMessages([
                'exam' => 'Published exams cannot be activated.',
            ]);
        }

        if (! $exam->schedules()->exists()) {
            throw ValidationException::withMessages([
                'exam' => 'Add at least one schedule before activating the exam.',
            ]);
        }

        $exam->update(['status' => ExamStatus::Active]);

        return $exam->refresh();
    }

    public function publish(Exam $exam, User $publisher): Exam
    {
        if ($exam->status !== ExamStatus::Active) {
            throw ValidationException::withMessages([
                'exam' => 'Only active exams can be published.',
            ]);
        }

        $exam->update([
            'status' => ExamStatus::Published,
            'published_at' => now(),
            'published_by' => $publisher->id,
        ]);

        return $exam->refresh();
    }

    public function unpublish(Exam $exam): Exam
    {
        if (! $exam->isPublished()) {
            throw ValidationException::withMessages([
                'exam' => 'Only published exams can be unpublished.',
            ]);
        }

        $exam->update([
            'status' => ExamStatus::Active,
            'published_at' => null,
            'published_by' => null,
        ]);

        return $exam->refresh();
    }

    /**
     * @param  array{
     *     class_id: int,
     *     subject_id: int,
     *     exam_date: string,
     *     start_time: string,
     *     end_time: string,
     *     full_marks: float|int|string,
     *     pass_marks: float|int|string
     * }  $data
     */
    public function createSchedule(Exam $exam, array $data): ExamSchedule
    {
        $this->assertExamEditable($exam);
        $this->assertScheduleTimes($data);
        $this->assertMarksBounds($data);

        if ($this->scheduleExists($exam->id, (int) $data['class_id'], (int) $data['subject_id'])) {
            throw ValidationException::withMessages([
                'subject_id' => 'This subject is already scheduled for the selected class in this exam.',
            ]);
        }

        return $exam->schedules()->create($data);
    }

    /**
     * @param  array{
     *     class_id: int,
     *     subject_id: int,
     *     exam_date: string,
     *     start_time: string,
     *     end_time: string,
     *     full_marks: float|int|string,
     *     pass_marks: float|int|string
     * }  $data
     */
    public function updateSchedule(ExamSchedule $schedule, array $data): ExamSchedule
    {
        $this->assertExamEditable($schedule->exam);
        $this->assertScheduleTimes($data);
        $this->assertMarksBounds($data);

        $duplicate = ExamSchedule::query()
            ->where('exam_id', $schedule->exam_id)
            ->where('class_id', $data['class_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('id', '!=', $schedule->id)
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'subject_id' => 'This subject is already scheduled for the selected class in this exam.',
            ]);
        }

        $schedule->update($data);

        return $schedule->refresh();
    }

    public function deleteSchedule(ExamSchedule $schedule): void
    {
        $this->assertExamEditable($schedule->exam);
        $schedule->delete();
    }

    /**
     * Bulk upsert marks for a schedule.
     *
     * @param  list<array{enrollment_id: int, marks_obtained: float|int|string, remarks?: ?string}>  $records
     * @return Collection<int, Mark>
     */
    public function enterMarks(ExamSchedule $schedule, array $records, User $enteredBy): Collection
    {
        $exam = $schedule->exam()->firstOrFail();

        if (! $exam->allowsMarkEntry()) {
            throw ValidationException::withMessages([
                'exam' => 'Marks can only be entered while the exam is active.',
            ]);
        }

        $fullMarks = (float) $schedule->full_marks;
        $enrollmentIds = collect($records)->pluck('enrollment_id')->map(fn ($id) => (int) $id)->unique();

        $enrollments = StudentEnrollment::query()
            ->whereIn('id', $enrollmentIds)
            ->where('class_id', $schedule->class_id)
            ->where('academic_session_id', $exam->academic_session_id)
            ->where('status', EnrollmentStatus::Active)
            ->get()
            ->keyBy('id');

        if ($enrollments->count() !== $enrollmentIds->count()) {
            throw ValidationException::withMessages([
                'records' => 'One or more enrollments are invalid for this exam schedule class/session.',
            ]);
        }

        return DB::transaction(function () use ($schedule, $records, $enteredBy, $fullMarks) {
            $saved = collect();

            foreach ($records as $record) {
                $obtained = (float) $record['marks_obtained'];

                if ($obtained < 0 || $obtained > $fullMarks) {
                    throw ValidationException::withMessages([
                        'records' => "Marks obtained must be between 0 and {$fullMarks}.",
                    ]);
                }

                $percentage = $fullMarks > 0 ? ($obtained / $fullMarks) * 100 : 0;
                $grade = $this->grades->resolveForPercentage($percentage);

                $mark = Mark::updateOrCreate(
                    [
                        'exam_schedule_id' => $schedule->id,
                        'enrollment_id' => $record['enrollment_id'],
                    ],
                    [
                        'marks_obtained' => $obtained,
                        'grade' => $grade?->name,
                        'remarks' => $record['remarks'] ?? null,
                        'entered_by' => $enteredBy->id,
                    ],
                );

                $saved->push($mark);
            }

            return $saved;
        });
    }

    /**
     * @return array{
     *     exam: Exam,
     *     enrollment: StudentEnrollment,
     *     rows: Collection<int, array{schedule: ExamSchedule, mark: ?Mark}>,
     *     total_full: float,
     *     total_obtained: float,
     *     percent: float
     * }
     */
    public function reportCard(Exam $exam, StudentEnrollment $enrollment): array
    {
        if ($enrollment->academic_session_id !== $exam->academic_session_id) {
            throw ValidationException::withMessages([
                'enrollment_id' => 'Enrollment does not belong to this exam session.',
            ]);
        }

        $schedules = ExamSchedule::query()
            ->with(['subject', 'marks' => fn ($q) => $q->where('enrollment_id', $enrollment->id)])
            ->where('exam_id', $exam->id)
            ->where('class_id', $enrollment->class_id)
            ->orderBy('exam_date')
            ->get();

        $rows = $schedules->map(function (ExamSchedule $schedule) {
            return [
                'schedule' => $schedule,
                'mark' => $schedule->marks->first(),
            ];
        });

        $totalFull = (float) $schedules->sum(fn (ExamSchedule $s) => (float) $s->full_marks);
        $totalObtained = (float) $rows->sum(fn ($row) => (float) ($row['mark']?->marks_obtained ?? 0));
        $percent = $totalFull > 0 ? round(($totalObtained / $totalFull) * 100, 2) : 0.0;

        return [
            'exam' => $exam->load('academicSession'),
            'enrollment' => $enrollment->load(['student', 'schoolClass', 'section']),
            'rows' => $rows,
            'total_full' => $totalFull,
            'total_obtained' => $totalObtained,
            'percent' => $percent,
            'overall_grade' => $this->grades->resolveForPercentage($percent)?->name,
        ];
    }

    public function reportCardPdf(Exam $exam, StudentEnrollment $enrollment)
    {
        $data = $this->reportCard($exam, $enrollment);

        return Pdf::loadView('admin.results.report-card-pdf', $data)
            ->setPaper('a4');
    }

    private function assertExamEditable(Exam $exam): void
    {
        if ($exam->isPublished()) {
            throw ValidationException::withMessages([
                'exam' => 'Published exams cannot be modified.',
            ]);
        }
    }

    private function assertDateRange(string $start, string $end): void
    {
        if (Carbon::parse($end)->lt(Carbon::parse($start))) {
            throw ValidationException::withMessages([
                'end_date' => 'End date must be on or after the start date.',
            ]);
        }
    }

    /**
     * @param  array{start_time: string, end_time: string}  $data
     */
    private function assertScheduleTimes(array $data): void
    {
        if (Carbon::parse($data['end_time'])->lte(Carbon::parse($data['start_time']))) {
            throw ValidationException::withMessages([
                'end_time' => 'End time must be after start time.',
            ]);
        }
    }

    /**
     * @param  array{full_marks: float|int|string, pass_marks: float|int|string}  $data
     */
    private function assertMarksBounds(array $data): void
    {
        if ((float) $data['full_marks'] <= 0) {
            throw ValidationException::withMessages([
                'full_marks' => 'Full marks must be greater than zero.',
            ]);
        }

        if ((float) $data['pass_marks'] < 0 || (float) $data['pass_marks'] > (float) $data['full_marks']) {
            throw ValidationException::withMessages([
                'pass_marks' => 'Pass marks must be between 0 and full marks.',
            ]);
        }
    }

    private function scheduleExists(int $examId, int $classId, int $subjectId): bool
    {
        return ExamSchedule::query()
            ->where('exam_id', $examId)
            ->where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->exists();
    }
}
