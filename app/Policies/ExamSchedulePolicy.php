<?php

namespace App\Policies;

use App\Models\ExamSchedule;
use App\Models\User;

class ExamSchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('exams.view') || $user->can('exams.manage');
    }

    public function view(User $user, ExamSchedule $examSchedule): bool
    {
        return $user->can('exams.view') || $user->can('exams.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('exams.manage');
    }

    public function update(User $user, ExamSchedule $examSchedule): bool
    {
        return $user->can('exams.manage');
    }

    public function delete(User $user, ExamSchedule $examSchedule): bool
    {
        return $user->can('exams.manage');
    }
}
