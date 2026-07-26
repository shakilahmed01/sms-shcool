<?php

namespace App\Policies;

use App\Models\StudentEnrollment;
use App\Models\User;

class StudentEnrollmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('students.view');
    }

    public function view(User $user, StudentEnrollment $enrollment): bool
    {
        if ($user->can('students.view')) {
            return true;
        }

        return $user->can('view', $enrollment->student);
    }

    public function create(User $user): bool
    {
        return $user->can('students.create');
    }

    public function update(User $user, StudentEnrollment $enrollment): bool
    {
        return $user->can('students.update');
    }

    public function delete(User $user, StudentEnrollment $enrollment): bool
    {
        return $user->can('students.delete');
    }
}
