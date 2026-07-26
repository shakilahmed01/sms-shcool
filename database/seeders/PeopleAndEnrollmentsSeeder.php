<?php

namespace Database\Seeders;

use App\Enums\EnrollmentStatus;
use App\Enums\Gender;
use App\Enums\ParentRelation;
use App\Enums\StudentStatus;
use App\Enums\TeacherStatus;
use App\Models\AcademicSession;
use App\Models\ClassSection;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PeopleAndEnrollmentsSeeder extends Seeder
{
    public function run(): void
    {
        $session = AcademicSession::where('is_current', true)->first()
            ?? AcademicSession::firstOrCreate(
                ['name' => '2026-2027'],
                ['start_date' => '2026-07-01', 'end_date' => '2027-06-30', 'is_current' => true],
            );

        $teachers = [
            ['email' => 'teacher1@school.test', 'name' => 'Teacher One', 'employee_no' => 'T1001'],
            ['email' => 'teacher2@school.test', 'name' => 'Teacher Two', 'employee_no' => 'T1002'],
        ];

        foreach ($teachers as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
            );
            $user->syncRoles(['teacher']);

            Teacher::firstOrCreate(
                ['employee_no' => $data['employee_no']],
                [
                    'user_id' => $user->id,
                    'phone' => '01700000001',
                    'join_date' => '2024-01-01',
                    'status' => TeacherStatus::Active,
                ],
            );
        }

        $students = collect();
        for ($i = 1; $i <= 20; $i++) {
            $admissionNo = sprintf('ADM%04d', $i);
            $student = Student::withTrashed()->firstOrCreate(
                ['admission_no' => $admissionNo],
                [
                    'user_id' => null,
                    'first_name' => 'Student',
                    'last_name' => (string) $i,
                    'dob' => sprintf('2012-%02d-15', (($i - 1) % 12) + 1),
                    'gender' => $i % 2 === 0 ? Gender::Female : Gender::Male,
                    'blood_group' => 'O+',
                    'address' => "Address {$i}",
                    'status' => StudentStatus::Active,
                ],
            );

            if ($student->trashed()) {
                $student->restore();
            }

            $students->push($student);
        }

        $parents = collect();
        for ($i = 1; $i <= 10; $i++) {
            $email = "parent{$i}@school.test";
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => "Parent {$i}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
            );
            $user->syncRoles(['parent']);

            $guardian = Guardian::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => sprintf('0180000%04d', $i),
                    'occupation' => 'Guardian',
                    'address' => "Parent address {$i}",
                ],
            );
            $parents->push($guardian);
        }

        // Link parents to students (support multiple children).
        // Parent 1 → students 1,2; Parent 2 → 3,4; ... Parent 10 → 19,20
        // Also give Parent 1 an extra child (student 3) to demonstrate multi-parent/multi-child.
        foreach ($parents as $index => $guardian) {
            $first = $students[$index * 2];
            $second = $students[$index * 2 + 1];

            $sync = [
                $first->id => ['relation' => ParentRelation::Father->value],
                $second->id => ['relation' => ParentRelation::Mother->value],
            ];

            if ($index === 0) {
                $sync[$students[2]->id] = ['relation' => ParentRelation::Guardian->value];
            }

            $guardian->students()->syncWithoutDetaching($sync);
        }

        $classSections = ClassSection::query()
            ->where('academic_session_id', $session->id)
            ->with(['schoolClass', 'section'])
            ->get();

        if ($classSections->isEmpty()) {
            $classes = SchoolClass::orderBy('numeric_order')->take(10)->get();
            $sections = Section::whereIn('name', ['A', 'B'])->get();
            foreach ($classes as $class) {
                foreach ($sections as $section) {
                    $classSections->push(ClassSection::firstOrCreate([
                        'class_id' => $class->id,
                        'section_id' => $section->id,
                        'academic_session_id' => $session->id,
                    ], ['capacity' => 40]));
                }
            }
        }

        $rollCounters = [];
        foreach ($students as $index => $student) {
            $classSection = $classSections[$index % $classSections->count()];
            $key = "{$classSection->class_id}-{$classSection->section_id}";
            $rollCounters[$key] = ($rollCounters[$key] ?? 0) + 1;

            StudentEnrollment::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'academic_session_id' => $session->id,
                ],
                [
                    'class_id' => $classSection->class_id,
                    'section_id' => $classSection->section_id,
                    'roll_no' => (string) $rollCounters[$key],
                    'status' => EnrollmentStatus::Active,
                ],
            );
        }
    }
}
