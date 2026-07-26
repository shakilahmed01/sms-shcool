<?php

namespace App\Policies;

use App\Models\Timetable;
use App\Models\User;

class TimetablePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('timetable.view') || $user->can('timetable.manage');
    }

    public function view(User $user, Timetable $timetable): bool
    {
        return $user->can('timetable.view') || $user->can('timetable.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('timetable.manage');
    }

    public function update(User $user, Timetable $timetable): bool
    {
        return $user->can('timetable.manage');
    }

    public function delete(User $user, Timetable $timetable): bool
    {
        return $user->can('timetable.manage');
    }
}
