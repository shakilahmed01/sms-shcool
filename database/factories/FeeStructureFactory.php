<?php

namespace Database\Factories;

use App\Models\AcademicSession;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeeStructure>
 */
class FeeStructureFactory extends Factory
{
    protected $model = FeeStructure::class;

    public function definition(): array
    {
        return [
            'academic_session_id' => AcademicSession::factory(),
            'class_id' => SchoolClass::factory(),
            'fee_type_id' => FeeType::factory(),
            'amount' => fake()->randomElement([500, 1000, 1500, 2000, 2500]),
            'due_day' => fake()->optional()->numberBetween(1, 28),
        ];
    }
}
