<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('fees.view') || $user->can('fees.manage') || $user->can('payments.view');
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->can('fees.view') || $user->can('fees.manage') || $user->can('payments.view');
    }

    public function create(User $user): bool
    {
        return $user->can('fees.manage');
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->can('fees.manage');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->can('fees.manage');
    }

    public function collect(User $user, Invoice $invoice): bool
    {
        return $user->can('payments.collect');
    }
}
