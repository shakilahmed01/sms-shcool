<?php

namespace App\Policies;

use App\Models\Grade;
use App\Models\User;

class GradePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('exams.manage') || $user->can('exams.view');
    }

    public function view(User $user, Grade $grade): bool
    {
        return $user->can('exams.manage') || $user->can('exams.view');
    }

    public function create(User $user): bool
    {
        return $user->can('exams.manage');
    }

    public function update(User $user, Grade $grade): bool
    {
        return $user->can('exams.manage');
    }

    public function delete(User $user, Grade $grade): bool
    {
        return $user->can('exams.manage');
    }
}
