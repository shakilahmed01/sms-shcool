<?php

namespace Database\Factories;

use App\Enums\TeacherStatus;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Teacher>
 */
class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'employee_no' => 'T'.fake()->unique()->numerify('####'),
            'phone' => fake()->numerify('01#########'),
            'join_date' => fake()->date(),
            'status' => TeacherStatus::Active,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => TeacherStatus::Inactive]);
    }
}
