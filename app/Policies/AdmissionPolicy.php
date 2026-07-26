<?php

namespace App\Policies;

use App\Models\Admission;
use App\Models\User;

class AdmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('admissions.view');
    }

    public function view(User $user, Admission $admission): bool
    {
        return $user->can('admissions.view');
    }

    public function create(User $user): bool
    {
        return $user->can('admissions.create');
    }

    public function update(User $user, Admission $admission): bool
    {
        return $user->can('admissions.update') && $admission->isPending();
    }

    public function delete(User $user, Admission $admission): bool
    {
        return $user->can('admissions.delete') && $admission->isPending();
    }

    public function approve(User $user, Admission $admission): bool
    {
        return $user->can('admissions.approve') && $admission->isPending();
    }

    public function reject(User $user, Admission $admission): bool
    {
        return $user->can('admissions.approve') && $admission->isPending();
    }
}
