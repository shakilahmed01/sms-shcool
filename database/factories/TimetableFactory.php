<?php

namespace Database\Factories;

use App\Enums\DayOfWeek;
use App\Models\AcademicSession;
use App\Models\Period;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Timetable>
 */
class TimetableFactory extends Factory
{
    protected $model = Timetable::class;

    public function definition(): array
    {
        return [
            'academic_session_id' => AcademicSession::factory(),
            'class_id' => SchoolClass::factory(),
            'section_id' => Section::factory(),
            'day_of_week' => fake()->randomElement(DayOfWeek::cases()),
            'period_id' => Period::factory(),
            'subject_id' => Subject::factory(),
            'teacher_id' => Teacher::factory(),
            'room' => 'R'.fake()->numberBetween(101, 210),
        ];
    }
}
