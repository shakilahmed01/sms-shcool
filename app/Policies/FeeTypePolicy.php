<?php

namespace App\Policies;

use App\Models\FeeType;
use App\Models\User;

class FeeTypePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('fees.view') || $user->can('fees.manage');
    }

    public function view(User $user, FeeType $feeType): bool
    {
        return $user->can('fees.view') || $user->can('fees.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('fees.manage');
    }

    public function update(User $user, FeeType $feeType): bool
    {
        return $user->can('fees.manage');
    }

    public function delete(User $user, FeeType $feeType): bool
    {
        return $user->can('fees.manage');
    }
}
