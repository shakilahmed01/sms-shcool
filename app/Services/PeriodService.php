<?php

namespace App\Services;

use App\Models\Period;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class PeriodService
{
    /**
     * @param  array{name: string, start_time: string, end_time: string, sort_order: int}  $data
     */
    public function create(array $data): Period
    {
        $this->assertValidTimeRange($data['start_time'], $data['end_time']);

        return Period::create($data);
    }

    /**
     * @param  array{name: string, start_time: string, end_time: string, sort_order: int}  $data
     */
    public function update(Period $period, array $data): Period
    {
        $this->assertValidTimeRange($data['start_time'], $data['end_time']);

        $period->update($data);

        return $period->refresh();
    }

    public function delete(Period $period): void
    {
        if ($period->timetables()->exists()) {
            throw ValidationException::withMessages([
                'period' => 'This period is used in the timetable and cannot be deleted.',
            ]);
        }

        $period->delete();
    }

    private function assertValidTimeRange(string $start, string $end): void
    {
        $startTime = Carbon::parse($start);
        $endTime = Carbon::parse($end);

        if ($endTime->lessThanOrEqualTo($startTime)) {
            throw ValidationException::withMessages([
                'end_time' => 'End time must be after start time.',
            ]);
        }
    }
}
