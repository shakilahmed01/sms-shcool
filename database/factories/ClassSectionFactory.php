<?php

namespace Database\Factories;

use App\Models\AcademicSession;
use App\Models\ClassSection;
use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassSection>
 */
class ClassSectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'class_id' => SchoolClass::factory(),
            'section_id' => Section::factory(),
            'academic_session_id' => AcademicSession::factory(),
            'capacity' => fake()->numberBetween(20, 60),
        ];
    }
}
