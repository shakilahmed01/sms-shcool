<?php

namespace Tests\Feature;

use App\Models\Guardian;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\AcademicFoundationSeeder;
use Database\Seeders\PeopleAndEnrollmentsSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeopleAndEnrollmentsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_demo_people_and_enrollments_idempotently(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(AcademicFoundationSeeder::class);
        $this->seed(PeopleAndEnrollmentsSeeder::class);
        $this->seed(PeopleAndEnrollmentsSeeder::class);

        $this->assertSame(2, Teacher::count());
        $this->assertSame(20, Student::count());
        $this->assertSame(10, Guardian::count());
        $this->assertSame(20, StudentEnrollment::count());
        $this->assertTrue(User::where('email', 'teacher1@school.test')->first()?->hasRole('teacher'));
        $this->assertTrue(User::where('email', 'parent1@school.test')->first()?->hasRole('parent'));

        $parent1 = Guardian::whereHas('user', fn ($q) => $q->where('email', 'parent1@school.test'))->first();
        $this->assertNotNull($parent1);
        $this->assertGreaterThanOrEqual(2, $parent1->students()->count());
    }
}
