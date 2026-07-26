<?php

namespace Database\Factories;

use App\Enums\EnrollmentStatus;
use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentEnrollment>
 */
class StudentEnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'academic_session_id' => AcademicSession::factory(),
            'class_id' => SchoolClass::factory(),
            'section_id' => Section::factory(),
            'roll_no' => (string) fake()->unique()->numberBetween(1, 9999),
            'status' => EnrollmentStatus::Active,
        ];
    }
}
