<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $grades = [
            ['name' => 'A+', 'min_mark' => 80, 'max_mark' => 100, 'remark' => 'Outstanding', 'sort_order' => 1],
            ['name' => 'A', 'min_mark' => 70, 'max_mark' => 79.99, 'remark' => 'Excellent', 'sort_order' => 2],
            ['name' => 'A-', 'min_mark' => 60, 'max_mark' => 69.99, 'remark' => 'Very Good', 'sort_order' => 3],
            ['name' => 'B', 'min_mark' => 50, 'max_mark' => 59.99, 'remark' => 'Good', 'sort_order' => 4],
            ['name' => 'C', 'min_mark' => 40, 'max_mark' => 49.99, 'remark' => 'Satisfactory', 'sort_order' => 5],
            ['name' => 'D', 'min_mark' => 33, 'max_mark' => 39.99, 'remark' => 'Pass', 'sort_order' => 6],
            ['name' => 'F', 'min_mark' => 0, 'max_mark' => 32.99, 'remark' => 'Fail', 'sort_order' => 7],
        ];

        foreach ($grades as $grade) {
            Grade::query()->updateOrCreate(['name' => $grade['name']], $grade);
        }
    }
}
