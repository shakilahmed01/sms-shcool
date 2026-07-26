<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('payments.view') || $user->can('payments.collect');
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->can('payments.view') || $user->can('payments.collect');
    }

    public function create(User $user): bool
    {
        return $user->can('payments.collect');
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $user->can('payments.collect') && $user->hasAnyRole(['super_admin', 'admin', 'accountant']);
    }
}
