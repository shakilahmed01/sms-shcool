<?php

namespace App\Policies;

use App\Models\Notice;
use App\Models\User;

class NoticePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('notices.view') || $user->can('notices.manage');
    }

    public function view(User $user, Notice $notice): bool
    {
        if ($user->can('notices.manage')) {
            return true;
        }

        if (! $user->can('notices.view') || ! $notice->isPublished()) {
            return false;
        }

        return app(\App\Services\NoticeService::class)
            ->visibleQuery($user)
            ->where('notices.id', $notice->id)
            ->exists();
    }

    public function create(User $user): bool
    {
        return $user->can('notices.manage');
    }

    public function update(User $user, Notice $notice): bool
    {
        return $user->can('notices.manage');
    }

    public function delete(User $user, Notice $notice): bool
    {
        return $user->can('notices.manage');
    }
}
