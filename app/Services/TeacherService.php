<?php

namespace App\Services;

use App\Enums\TeacherStatus;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TeacherService
{
    /**
     * @param  array{
     *     name: string,
     *     email: string,
     *     password?: string,
     *     employee_no: string,
     *     phone?: ?string,
     *     join_date?: ?string,
     *     status?: string|TeacherStatus
     * }  $data
     */
    public function create(array $data): Teacher
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'] ?? 'password',
                'email_verified_at' => now(),
            ]);
            $user->assignRole('teacher');

            return Teacher::create([
                'user_id' => $user->id,
                'employee_no' => $data['employee_no'],
                'phone' => $data['phone'] ?? null,
                'join_date' => $data['join_date'] ?? null,
                'status' => $data['status'] ?? TeacherStatus::Active,
            ]);
        });
    }

    /**
     * @param  array{
     *     name: string,
     *     email: string,
     *     password?: ?string,
     *     employee_no: string,
     *     phone?: ?string,
     *     join_date?: ?string,
     *     status?: string|TeacherStatus
     * }  $data
     */
    public function update(Teacher $teacher, array $data): Teacher
    {
        return DB::transaction(function () use ($teacher, $data) {
            $user = $teacher->user;
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }

            $user->update($userData);
            if (! $user->hasRole('teacher')) {
                $user->assignRole('teacher');
            }

            $teacher->update([
                'employee_no' => $data['employee_no'],
                'phone' => $data['phone'] ?? null,
                'join_date' => $data['join_date'] ?? null,
                'status' => $data['status'] ?? $teacher->status,
            ]);

            return $teacher->refresh();
        });
    }

    /**
     * Soft-delete is not used for teachers; remove the profile only.
     * Shared users are left intact.
     */
    public function delete(Teacher $teacher): void
    {
        $teacher->delete();
    }
}
