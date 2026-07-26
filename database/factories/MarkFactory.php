<?php

namespace Database\Factories;

use App\Models\ExamSchedule;
use App\Models\Mark;
use App\Models\StudentEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mark>
 */
class MarkFactory extends Factory
{
    protected $model = Mark::class;

    public function definition(): array
    {
        return [
            'exam_schedule_id' => ExamSchedule::factory(),
            'enrollment_id' => StudentEnrollment::factory(),
            'marks_obtained' => fake()->randomFloat(2, 0, 100),
            'grade' => null,
            'remarks' => null,
            'entered_by' => null,
        ];
    }
}
