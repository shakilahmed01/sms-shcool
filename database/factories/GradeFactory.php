<?php

namespace Database\Factories;

use App\Models\Grade;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    protected $model = Grade::class;

    public function definition(): array
    {
        $min = fake()->numberBetween(0, 80);

        return [
            'name' => strtoupper(fake()->unique()->lexify('??')),
            'min_mark' => $min,
            'max_mark' => min(100, $min + 20),
            'remark' => fake()->optional()->word(),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
