<?php

namespace Database\Factories;

use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamSchedule>
 */
class ExamScheduleFactory extends Factory
{
    protected $model = ExamSchedule::class;

    public function definition(): array
    {
        return [
            'exam_id' => Exam::factory(),
            'class_id' => SchoolClass::factory(),
            'subject_id' => Subject::factory(),
            'exam_date' => now()->addDays(fake()->numberBetween(1, 14))->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'full_marks' => 100,
            'pass_marks' => 33,
        ];
    }
}
