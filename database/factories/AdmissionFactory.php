<?php

namespace Database\Factories;

use App\Enums\AdmissionStatus;
use App\Enums\Gender;
use App\Models\AcademicSession;
use App\Models\Admission;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Admission>
 */
class AdmissionFactory extends Factory
{
    protected $model = Admission::class;

    public function definition(): array
    {
        return [
            'application_no' => 'APP'.fake()->unique()->numerify('########'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'dob' => fake()->dateTimeBetween('-15 years', '-5 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(Gender::cases()),
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']),
            'address' => fake()->address(),
            'applied_class_id' => SchoolClass::factory(),
            'academic_session_id' => AcademicSession::factory(),
            'status' => AdmissionStatus::Pending,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'notes' => null,
            'student_id' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => AdmissionStatus::Pending]);
    }

    public function approved(): static
    {
        return $this->state([
            'status' => AdmissionStatus::Approved,
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state([
            'status' => AdmissionStatus::Rejected,
            'reviewed_at' => now(),
            'notes' => 'Rejected by reviewer.',
        ]);
    }
}
