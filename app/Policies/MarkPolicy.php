<?php

namespace App\Policies;

use App\Models\Mark;
use App\Models\User;

class MarkPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('results.view') || $user->can('results.enter');
    }

    public function view(User $user, Mark $mark): bool
    {
        return $user->can('results.view') || $user->can('results.enter');
    }

    public function create(User $user): bool
    {
        return $user->can('results.enter');
    }

    public function update(User $user, Mark $mark): bool
    {
        return $user->can('results.enter');
    }

    public function enter(User $user): bool
    {
        return $user->can('results.enter');
    }

    public function publish(User $user): bool
    {
        return $user->can('results.publish');
    }
}
