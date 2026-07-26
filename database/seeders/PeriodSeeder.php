<?php

namespace Database\Seeders;

use App\Models\Period;
use Illuminate\Database\Seeder;

class PeriodSeeder extends Seeder
{
    public function run(): void
    {
        $periods = [
            ['name' => 'Period 1', 'start_time' => '08:00', 'end_time' => '08:40', 'sort_order' => 1],
            ['name' => 'Period 2', 'start_time' => '08:45', 'end_time' => '09:25', 'sort_order' => 2],
            ['name' => 'Period 3', 'start_time' => '09:30', 'end_time' => '10:10', 'sort_order' => 3],
            ['name' => 'Period 4', 'start_time' => '10:25', 'end_time' => '11:05', 'sort_order' => 4],
            ['name' => 'Period 5', 'start_time' => '11:10', 'end_time' => '11:50', 'sort_order' => 5],
            ['name' => 'Period 6', 'start_time' => '11:55', 'end_time' => '12:35', 'sort_order' => 6],
            ['name' => 'Period 7', 'start_time' => '13:20', 'end_time' => '14:00', 'sort_order' => 7],
            ['name' => 'Period 8', 'start_time' => '14:05', 'end_time' => '14:45', 'sort_order' => 8],
        ];

        foreach ($periods as $period) {
            Period::query()->updateOrCreate(
                ['name' => $period['name']],
                $period,
            );
        }
    }
}
