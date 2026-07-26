<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Permission groups as defined in docs/PLAN.md.
     *
     * @var array<string, list<string>>
     */
    public const PERMISSIONS = [
        'academic' => ['view', 'create', 'update', 'delete'],
        'students' => ['view', 'create', 'update', 'delete'],
        'teachers' => ['view', 'create', 'update', 'delete'],
        'parents' => ['view', 'create', 'update', 'delete'],
        'admissions' => ['view', 'create', 'update', 'delete', 'approve'],
        'attendance' => ['view', 'mark', 'report'],
        'timetable' => ['view', 'manage'],
        'exams' => ['view', 'manage'],
        'results' => ['view', 'enter', 'publish'],
        'fees' => ['view', 'manage'],
        'payments' => ['view', 'collect'],
        'notices' => ['view', 'manage'],
        'reports' => ['view'],
        'settings' => ['view', 'update'],
    ];

    /**
     * @var array<string, list<string>|string>
     */
    public const ROLES = [
        'super_admin' => '*',
        'admin' => '*',
        'teacher' => [
            'students.view',
            'attendance.view', 'attendance.mark', 'attendance.report',
            'timetable.view',
            'exams.view',
            'results.view', 'results.enter',
            'notices.view',
        ],
        'student' => [
            'attendance.view',
            'timetable.view',
            'exams.view',
            'results.view',
            'fees.view',
            'notices.view',
        ],
        'parent' => [
            'attendance.view',
            'timetable.view',
            'exams.view',
            'results.view',
            'fees.view',
            'notices.view',
        ],
        'accountant' => [
            'students.view',
            'fees.view', 'fees.manage',
            'payments.view', 'payments.collect',
            'reports.view',
            'notices.view',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $allPermissions = [];

        foreach (self::PERMISSIONS as $group => $actions) {
            foreach ($actions as $action) {
                $name = "{$group}.{$action}";
                Permission::findOrCreate($name);
                $allPermissions[] = $name;
            }
        }

        foreach (self::ROLES as $role => $permissions) {
            Role::findOrCreate($role)->syncPermissions(
                $permissions === '*' ? $allPermissions : $permissions
            );
        }
    }
}
