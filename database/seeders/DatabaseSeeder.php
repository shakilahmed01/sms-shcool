<?php

namespace Database\Seeders;

use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(AcademicFoundationSeeder::class);

        User::firstOrCreate(
            ['email' => 'admin@school.test'],
            ['name' => 'Super Admin', 'password' => 'password', 'email_verified_at' => now()],
        )->syncRoles('super_admin');

        $this->call(PeopleAndEnrollmentsSeeder::class);
        $this->call(PeriodSeeder::class);
        $this->call(GradeSeeder::class);
        $this->call(FeesAndPaymentsSeeder::class);

        SchoolSetting::current();
    }
}
