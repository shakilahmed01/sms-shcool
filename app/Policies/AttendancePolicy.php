<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;

class AttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('attendance.view') || $user->can('attendance.report');
    }

    public function view(User $user, Attendance $attendance): bool
    {
        return $user->can('attendance.view') || $user->can('attendance.report');
    }

    public function create(User $user): bool
    {
        return $user->can('attendance.mark');
    }

    public function update(User $user, Attendance $attendance): bool
    {
        return $user->can('attendance.mark');
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        return $user->can('attendance.mark') && $user->hasAnyRole(['super_admin', 'admin']);
    }

    public function mark(User $user): bool
    {
        return $user->can('attendance.mark');
    }

    public function report(User $user): bool
    {
        return $user->can('attendance.report');
    }
}
