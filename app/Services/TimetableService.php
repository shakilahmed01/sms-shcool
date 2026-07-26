<?php

namespace App\Services;

use App\Enums\DayOfWeek;
use App\Models\Period;
use App\Models\Timetable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TimetableService
{
    /**
     * @param  array{
     *     academic_session_id: int,
     *     class_id: int,
     *     section_id: int,
     *     day_of_week: string,
     *     period_id: int,
     *     subject_id: int,
     *     teacher_id: int,
     *     room?: ?string
     * }  $data
     */
    public function create(array $data): Timetable
    {
        return DB::transaction(function () use ($data) {
            $this->assertNoConflicts($data);

            return Timetable::create($data);
        });
    }

    /**
     * @param  array{
     *     academic_session_id: int,
     *     class_id: int,
     *     section_id: int,
     *     day_of_week: string,
     *     period_id: int,
     *     subject_id: int,
     *     teacher_id: int,
     *     room?: ?string
     * }  $data
     */
    public function update(Timetable $timetable, array $data): Timetable
    {
        return DB::transaction(function () use ($timetable, $data) {
            $this->assertNoConflicts($data, $timetable->id);

            $timetable->update($data);

            return $timetable->refresh();
        });
    }

    public function delete(Timetable $timetable): void
    {
        $timetable->delete();
    }

    /**
     * Grid keyed by day then period for a class/section/session.
     *
     * @return array{
     *     days: list<DayOfWeek>,
     *     periods: Collection<int, Period>,
     *     cells: array<string, array<int, ?Timetable>>
     * }
     */
    public function classGrid(int $sessionId, int $classId, int $sectionId): array
    {
        $periods = Period::query()->orderBy('sort_order')->orderBy('start_time')->get();
        $days = DayOfWeek::cases();

        $entries = Timetable::query()
            ->with(['subject', 'teacher.user', 'period'])
            ->where('academic_session_id', $sessionId)
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->get();

        $cells = [];
        foreach ($days as $day) {
            $cells[$day->value] = [];
            foreach ($periods as $period) {
                $cells[$day->value][$period->id] = null;
            }
        }

        foreach ($entries as $entry) {
            $cells[$entry->day_of_week->value][$entry->period_id] = $entry;
        }

        return [
            'days' => $days,
            'periods' => $periods,
            'cells' => $cells,
        ];
    }

    /**
     * @param  array{
     *     academic_session_id: int,
     *     class_id: int,
     *     section_id: int,
     *     day_of_week: string,
     *     period_id: int,
     *     subject_id: int,
     *     teacher_id: int,
     *     room?: ?string
     * }  $data
     */
    private function assertNoConflicts(array $data, ?int $ignoreId = null): void
    {
        $classConflict = $this->slotQuery($data, $ignoreId)
            ->where('class_id', $data['class_id'])
            ->where('section_id', $data['section_id'])
            ->exists();

        if ($classConflict) {
            throw ValidationException::withMessages([
                'period_id' => 'This class/section already has a lesson in that period on the selected day.',
            ]);
        }

        $teacherConflict = $this->slotQuery($data, $ignoreId)
            ->where('teacher_id', $data['teacher_id'])
            ->exists();

        if ($teacherConflict) {
            throw ValidationException::withMessages([
                'teacher_id' => 'This teacher is already assigned to another class in that period on the selected day.',
            ]);
        }
    }

    /**
     * @param  array{academic_session_id: int, day_of_week: string, period_id: int}  $data
     */
    private function slotQuery(array $data, ?int $ignoreId = null): Builder
    {
        return Timetable::query()
            ->where('academic_session_id', $data['academic_session_id'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('period_id', $data['period_id'])
            ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId));
    }
}
