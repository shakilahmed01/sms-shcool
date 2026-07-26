<?php

namespace Database\Factories;

use App\Enums\SubjectType;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->unique()->words(2, true)),
            'code' => strtoupper(fake()->unique()->bothify('SUB-###')),
            'type' => fake()->randomElement(SubjectType::cases()),
        ];
    }
}
