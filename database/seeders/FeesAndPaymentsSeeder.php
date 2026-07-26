<?php

namespace Database\Seeders;

use App\Models\AcademicSession;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class FeesAndPaymentsSeeder extends Seeder
{
    public function run(): void
    {
        $tuition = FeeType::query()->updateOrCreate(
            ['name' => 'Tuition Fee'],
            ['description' => 'Monthly tuition', 'is_recurring' => true],
        );
        $admission = FeeType::query()->updateOrCreate(
            ['name' => 'Admission Fee'],
            ['description' => 'One-time admission', 'is_recurring' => false],
        );
        $lab = FeeType::query()->updateOrCreate(
            ['name' => 'Lab Fee'],
            ['description' => 'Science lab', 'is_recurring' => true],
        );

        $session = AcademicSession::current() ?? AcademicSession::query()->first();
        if (! $session) {
            return;
        }

        $classes = SchoolClass::query()
            ->whereBetween('numeric_order', [6, 10])
            ->orderBy('numeric_order')
            ->get();

        foreach ($classes as $class) {
            FeeStructure::query()->updateOrCreate(
                [
                    'academic_session_id' => $session->id,
                    'class_id' => $class->id,
                    'fee_type_id' => $tuition->id,
                ],
                ['amount' => 1000 + ($class->numeric_order * 100), 'due_day' => 10],
            );
            FeeStructure::query()->updateOrCreate(
                [
                    'academic_session_id' => $session->id,
                    'class_id' => $class->id,
                    'fee_type_id' => $admission->id,
                ],
                ['amount' => 2000, 'due_day' => null],
            );
            FeeStructure::query()->updateOrCreate(
                [
                    'academic_session_id' => $session->id,
                    'class_id' => $class->id,
                    'fee_type_id' => $lab->id,
                ],
                ['amount' => 500, 'due_day' => 10],
            );
        }
    }
}
