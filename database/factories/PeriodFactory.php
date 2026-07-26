<?php

namespace Database\Factories;

use App\Models\Period;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Period>
 */
class PeriodFactory extends Factory
{
    protected $model = Period::class;

    public function definition(): array
    {
        $startHour = fake()->numberBetween(8, 14);

        return [
            'name' => 'Period '.fake()->unique()->numberBetween(1, 99),
            'start_time' => sprintf('%02d:00', $startHour),
            'end_time' => sprintf('%02d:40', $startHour),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
