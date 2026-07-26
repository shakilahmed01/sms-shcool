<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentStatus;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    /**
     * Bulk mark attendance for a class/section/session on a given date.
     * Upserts by unique (enrollment_id, date).
     *
     * @param  array{
     *     date: string,
     *     academic_session_id: int,
     *     class_id: int,
     *     section_id: int,
     *     records: list<array{enrollment_id: int, status: string, remarks?: ?string}>
     * }  $data
     * @return Collection<int, Attendance>
     */
    public function markForClass(array $data, User $marker): Collection
    {
        return DB::transaction(function () use ($data, $marker) {
            $enrollmentIds = collect($data['records'])->pluck('enrollment_id')->map(fn ($id) => (int) $id)->unique();

            $enrollments = StudentEnrollment::query()
                ->whereIn('id', $enrollmentIds)
                ->where('academic_session_id', $data['academic_session_id'])
                ->where('class_id', $data['class_id'])
                ->where('section_id', $data['section_id'])
                ->where('status', EnrollmentStatus::Active)
                ->get()
                ->keyBy('id');

            if ($enrollments->count() !== $enrollmentIds->count()) {
                throw ValidationException::withMessages([
                    'records' => 'One or more enrollments are invalid for the selected class, section, and session.',
                ]);
            }

            $date = Carbon::parse($data['date'])->toDateString();
            $saved = collect();

            foreach ($data['records'] as $record) {
                $saved->push($this->upsertByEnrollmentAndDate(
                    (int) $record['enrollment_id'],
                    $date,
                    [
                        'status' => $record['status'],
                        'remarks' => $record['remarks'] ?? null,
                        'marked_by' => $marker->id,
                    ],
                ));
            }

            return $saved;
        });
    }

    /**
     * @param  array{enrollment_id: int, date: string, status: string, remarks?: ?string}  $data
     */
    public function upsert(array $data, User $marker): Attendance
    {
        $enrollment = StudentEnrollment::query()->findOrFail($data['enrollment_id']);

        if ($enrollment->status !== EnrollmentStatus::Active) {
            throw ValidationException::withMessages([
                'enrollment_id' => 'Attendance can only be marked for active enrollments.',
            ]);
        }

        return $this->upsertByEnrollmentAndDate(
            $enrollment->id,
            Carbon::parse($data['date'])->toDateString(),
            [
                'status' => $data['status'],
                'remarks' => $data['remarks'] ?? null,
                'marked_by' => $marker->id,
            ],
        );
    }

    /**
     * @param  array{status: string, remarks?: ?string, marked_by: int}  $attributes
     */
    private function upsertByEnrollmentAndDate(int $enrollmentId, string $date, array $attributes): Attendance
    {
        $attendance = Attendance::query()
            ->where('enrollment_id', $enrollmentId)
            ->whereDate('date', $date)
            ->first();

        if ($attendance) {
            $attendance->fill($attributes)->save();

            return $attendance->refresh();
        }

        return Attendance::create([
            'enrollment_id' => $enrollmentId,
            'date' => $date,
            ...$attributes,
        ]);
    }

    public function delete(Attendance $attendance): void
    {
        $attendance->delete();
    }

    /**
     * @return array{date: Carbon, rows: Collection, summary: array<string, int>}
     */
    public function dailyReport(string $date, ?int $sessionId = null, ?int $classId = null, ?int $sectionId = null): array
    {
        $query = Attendance::query()
            ->with(['enrollment.student', 'enrollment.schoolClass', 'enrollment.section', 'marker'])
            ->whereDate('date', $date)
            ->whereHas('enrollment', function ($q) use ($sessionId, $classId, $sectionId) {
                if ($sessionId) {
                    $q->where('academic_session_id', $sessionId);
                }
                if ($classId) {
                    $q->where('class_id', $classId);
                }
                if ($sectionId) {
                    $q->where('section_id', $sectionId);
                }
            });

        $rows = $query
            ->join('student_enrollments', 'student_enrollments.id', '=', 'attendances.enrollment_id')
            ->orderBy('student_enrollments.roll_no')
            ->select('attendances.*')
            ->get();

        return [
            'date' => Carbon::parse($date),
            'rows' => $rows,
            'summary' => $this->summarize($rows),
        ];
    }

    /**
     * @return array{
     *     month: Carbon,
     *     students: Collection<int, array{enrollment: StudentEnrollment, counts: array<string, int>, total: int, percent: float}>,
     *     days: list<string>
     * }
     */
    public function monthlyReport(string $month, int $sessionId, int $classId, int $sectionId): array
    {
        $start = Carbon::parse($month.'-01')->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $enrollments = StudentEnrollment::query()
            ->with('student')
            ->where('academic_session_id', $sessionId)
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->where('status', EnrollmentStatus::Active)
            ->orderBy('roll_no')
            ->get();

        $attendances = Attendance::query()
            ->whereIn('enrollment_id', $enrollments->pluck('id'))
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->groupBy('enrollment_id');

        $days = [];
        foreach (CarbonPeriod::create($start, $end) as $day) {
            $days[] = $day->toDateString();
        }

        $students = $enrollments->map(function (StudentEnrollment $enrollment) use ($attendances, $days) {
            $records = $attendances->get($enrollment->id, collect());
            $counts = [
                AttendanceStatus::Present->value => 0,
                AttendanceStatus::Absent->value => 0,
                AttendanceStatus::Late->value => 0,
                AttendanceStatus::Excused->value => 0,
            ];

            foreach ($records as $record) {
                $counts[$record->status->value] = ($counts[$record->status->value] ?? 0) + 1;
            }

            $marked = array_sum($counts);
            $presentLike = $counts[AttendanceStatus::Present->value] + $counts[AttendanceStatus::Late->value];

            return [
                'enrollment' => $enrollment,
                'counts' => $counts,
                'total' => $marked,
                'percent' => $marked > 0 ? round(($presentLike / $marked) * 100, 1) : 0.0,
                'by_date' => $records->keyBy(fn (Attendance $a) => $a->date->toDateString()),
            ];
        });

        return [
            'month' => $start,
            'students' => $students,
            'days' => $days,
        ];
    }

    /**
     * @return array{student: Student, enrollment: StudentEnrollment, rows: Collection, summary: array<string, int>}
     */
    public function studentReport(int $enrollmentId, ?string $from = null, ?string $to = null): array
    {
        $enrollment = StudentEnrollment::with(['student', 'schoolClass', 'section', 'academicSession'])
            ->findOrFail($enrollmentId);

        $query = Attendance::query()
            ->with('marker')
            ->where('enrollment_id', $enrollment->id)
            ->orderBy('date');

        if ($from) {
            $query->whereDate('date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('date', '<=', $to);
        }

        $rows = $query->get();

        return [
            'student' => $enrollment->student,
            'enrollment' => $enrollment,
            'rows' => $rows,
            'summary' => $this->summarize($rows),
        ];
    }

    /**
     * @param  Collection<int, Attendance>  $rows
     * @return array<string, int>
     */
    private function summarize(Collection $rows): array
    {
        $summary = [
            AttendanceStatus::Present->value => 0,
            AttendanceStatus::Absent->value => 0,
            AttendanceStatus::Late->value => 0,
            AttendanceStatus::Excused->value => 0,
        ];

        foreach ($rows as $row) {
            $summary[$row->status->value] = ($summary[$row->status->value] ?? 0) + 1;
        }

        return $summary;
    }
}
