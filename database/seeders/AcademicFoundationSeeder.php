<?php

namespace Database\Seeders;

use App\Enums\SubjectType;
use App\Models\AcademicSession;
use App\Models\ClassSection;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Services\AcademicSessionService;
use Illuminate\Database\Seeder;

class AcademicFoundationSeeder extends Seeder
{
    public function run(): void
    {
        $session = AcademicSession::firstOrCreate(
            ['name' => '2026-2027'],
            ['start_date' => '2026-07-01', 'end_date' => '2027-06-30'],
        );

        if (! AcademicSession::where('is_current', true)->exists()) {
            app(AcademicSessionService::class)->makeCurrent($session);
        }

        $classes = collect(range(1, 10))->map(
            fn (int $n) => SchoolClass::firstOrCreate(['name' => "Class {$n}"], ['numeric_order' => $n])
        );

        $sections = collect(['A', 'B'])->map(
            fn (string $name) => Section::firstOrCreate(['name' => $name])
        );

        $subjects = collect([
            ['name' => 'Bangla', 'code' => 'BAN', 'type' => SubjectType::Theory],
            ['name' => 'English', 'code' => 'ENG', 'type' => SubjectType::Theory],
            ['name' => 'Mathematics', 'code' => 'MATH', 'type' => SubjectType::Theory],
            ['name' => 'Science', 'code' => 'SCI', 'type' => SubjectType::Theory],
            ['name' => 'Social Science', 'code' => 'SOC', 'type' => SubjectType::Theory],
            ['name' => 'Religion', 'code' => 'REL', 'type' => SubjectType::Theory],
            ['name' => 'ICT', 'code' => 'ICT', 'type' => SubjectType::Practical],
            ['name' => 'Physical Education', 'code' => 'PE', 'type' => SubjectType::Practical],
        ])->map(fn (array $subject) => Subject::firstOrCreate(['code' => $subject['code']], $subject));

        foreach ($classes as $class) {
            foreach ($sections as $section) {
                ClassSection::firstOrCreate([
                    'class_id' => $class->id,
                    'section_id' => $section->id,
                    'academic_session_id' => $session->id,
                ], ['capacity' => 40]);
            }

            foreach ($subjects as $subject) {
                ClassSubject::firstOrCreate([
                    'class_id' => $class->id,
                    'subject_id' => $subject->id,
                    'academic_session_id' => $session->id,
                ], ['full_marks' => 100, 'pass_marks' => 33]);
            }
        }
    }
}
