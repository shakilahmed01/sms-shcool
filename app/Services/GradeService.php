<?php

namespace App\Services;

use App\Models\Grade;
use Illuminate\Validation\ValidationException;

class GradeService
{
    /**
     * @param  array{name: string, min_mark: float|int|string, max_mark: float|int|string, remark?: ?string, sort_order: int}  $data
     */
    public function create(array $data): Grade
    {
        $this->assertValidRange($data);

        return Grade::create($data);
    }

    /**
     * @param  array{name: string, min_mark: float|int|string, max_mark: float|int|string, remark?: ?string, sort_order: int}  $data
     */
    public function update(Grade $grade, array $data): Grade
    {
        $this->assertValidRange($data);
        $grade->update($data);

        return $grade->refresh();
    }

    public function delete(Grade $grade): void
    {
        $grade->delete();
    }

    public function resolveForPercentage(float $percentage): ?Grade
    {
        return Grade::query()
            ->where('min_mark', '<=', $percentage)
            ->where('max_mark', '>=', $percentage)
            ->orderByDesc('min_mark')
            ->first();
    }

    /**
     * @param  array{min_mark: float|int|string, max_mark: float|int|string}  $data
     */
    private function assertValidRange(array $data): void
    {
        if ((float) $data['max_mark'] < (float) $data['min_mark']) {
            throw ValidationException::withMessages([
                'max_mark' => 'Max mark must be greater than or equal to min mark.',
            ]);
        }
    }
}
