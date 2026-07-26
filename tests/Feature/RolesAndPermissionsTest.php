<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolesAndPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_all_roles_are_seeded(): void
    {
        foreach (['super_admin', 'admin', 'teacher', 'student', 'parent', 'accountant'] as $role) {
            $this->assertTrue(Role::where('name', $role)->exists(), "Role [{$role}] is missing.");
        }
    }

    public function test_admin_roles_hold_every_permission(): void
    {
        $admin = User::factory()->create()->assignRole('admin');

        foreach (RolesAndPermissionsSeeder::PERMISSIONS as $group => $actions) {
            foreach ($actions as $action) {
                $this->assertTrue($admin->can("{$group}.{$action}"));
            }
        }
    }

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    #[DataProvider('nonAdminRoles')]
    public function test_non_admin_roles_cannot_access_admin_routes(string $role): void
    {
        $user = User::factory()->create()->assignRole($role);

        $this->actingAs($user)->get('/admin/settings')->assertForbidden();
        $this->actingAs($user)->put('/admin/settings', ['name' => 'Hacked'])->assertForbidden();
    }

    public static function nonAdminRoles(): array
    {
        return [
            'teacher' => ['teacher'],
            'student' => ['student'],
            'parent' => ['parent'],
            'accountant' => ['accountant'],
        ];
    }

    public function test_admin_and_super_admin_can_access_admin_routes(): void
    {
        $admin = User::factory()->create()->assignRole('admin');
        $superAdmin = User::factory()->create()->assignRole('super_admin');

        $this->actingAs($admin)->get('/admin/settings')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/settings')->assertOk();
    }

    public function test_teacher_only_has_teaching_permissions(): void
    {
        $teacher = User::factory()->create()->assignRole('teacher');

        $this->assertTrue($teacher->can('attendance.mark'));
        $this->assertTrue($teacher->can('results.enter'));
        $this->assertFalse($teacher->can('settings.update'));
        $this->assertFalse($teacher->can('fees.manage'));
        $this->assertFalse($teacher->can('students.delete'));
    }
}
