<?php

namespace Database\Factories;

use App\Enums\ExamStatus;
use App\Models\AcademicSession;
use App\Models\Exam;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exam>
 */
class ExamFactory extends Factory
{
    protected $model = Exam::class;

    public function definition(): array
    {
        $start = now()->addDays(7);

        return [
            'academic_session_id' => AcademicSession::factory(),
            'name' => fake()->randomElement(['Midterm', 'Final', 'Unit Test']).' '.fake()->year(),
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addDays(10)->toDateString(),
            'status' => ExamStatus::Draft,
            'published_at' => null,
            'published_by' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => ['status' => ExamStatus::Active]);
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => ExamStatus::Published,
            'published_at' => now(),
        ]);
    }
}
