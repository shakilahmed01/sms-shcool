<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\NoticeAudience;
use App\Models\Notice;
use App\Models\NoticeRecipient;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class NoticeService
{
    /**
     * @param  array{
     *     title: string,
     *     body: string,
     *     audience: string,
     *     published_at?: ?string,
     *     roles?: list<string>,
     *     class_ids?: list<int>
     * }  $data
     */
    public function create(array $data, User $creator): Notice
    {
        return DB::transaction(function () use ($data, $creator) {
            $notice = Notice::create([
                'title' => $data['title'],
                'body' => $data['body'],
                'audience' => $data['audience'],
                'published_at' => $data['published_at'] ?? null,
                'created_by' => $creator->id,
            ]);

            $this->syncRecipients($notice, $data);

            return $notice->load('recipients');
        });
    }

    /**
     * @param  array{
     *     title: string,
     *     body: string,
     *     audience: string,
     *     published_at?: ?string,
     *     roles?: list<string>,
     *     class_ids?: list<int>
     * }  $data
     */
    public function update(Notice $notice, array $data): Notice
    {
        return DB::transaction(function () use ($notice, $data) {
            $notice->update([
                'title' => $data['title'],
                'body' => $data['body'],
                'audience' => $data['audience'],
                'published_at' => array_key_exists('published_at', $data) ? $data['published_at'] : $notice->published_at,
            ]);

            $notice->recipients()->delete();
            $this->syncRecipients($notice, $data);

            return $notice->refresh()->load('recipients');
        });
    }

    public function delete(Notice $notice): void
    {
        $notice->delete();
    }

    public function publish(Notice $notice): Notice
    {
        $notice->update(['published_at' => now()]);

        return $notice->refresh();
    }

    public function unpublish(Notice $notice): Notice
    {
        $notice->update(['published_at' => null]);

        return $notice->refresh();
    }

    /**
     * Published notices visible to the given user.
     *
     * @return Collection<int, Notice>
     */
    public function visibleFor(User $user, int $limit = 50): Collection
    {
        return $this->visibleQuery($user)
            ->with(['creator', 'recipients.schoolClass'])
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    public function visibleQuery(User $user): Builder
    {
        $roles = $user->getRoleNames()->all();
        $classIds = $this->classIdsFor($user);

        return Notice::query()
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function (Builder $q) use ($roles, $classIds) {
                $q->where('audience', NoticeAudience::All->value)
                    ->orWhere(function (Builder $roleQ) use ($roles) {
                        $roleQ->where('audience', NoticeAudience::Role->value)
                            ->whereHas('recipients', fn (Builder $r) => $r->whereIn('role', $roles));
                    })
                    ->orWhere(function (Builder $classQ) use ($classIds) {
                        if ($classIds === []) {
                            $classQ->whereRaw('0 = 1');

                            return;
                        }

                        $classQ->where('audience', NoticeAudience::SchoolClass->value)
                            ->whereHas('recipients', fn (Builder $r) => $r->whereIn('class_id', $classIds));
                    });
            });
    }

    /**
     * @param  array{audience: string, roles?: list<string>, class_ids?: list<int>}  $data
     */
    private function syncRecipients(Notice $notice, array $data): void
    {
        $audience = NoticeAudience::from($data['audience']);

        if ($audience === NoticeAudience::All) {
            return;
        }

        if ($audience === NoticeAudience::Role) {
            $roles = collect($data['roles'] ?? [])->filter()->unique()->values();
            if ($roles->isEmpty()) {
                throw ValidationException::withMessages([
                    'roles' => 'Select at least one role for role-targeted notices.',
                ]);
            }

            foreach ($roles as $role) {
                NoticeRecipient::create([
                    'notice_id' => $notice->id,
                    'role' => $role,
                    'class_id' => null,
                ]);
            }

            return;
        }

        $classIds = collect($data['class_ids'] ?? [])->map(fn ($id) => (int) $id)->filter()->unique()->values();
        if ($classIds->isEmpty()) {
            throw ValidationException::withMessages([
                'class_ids' => 'Select at least one class for class-targeted notices.',
            ]);
        }

        foreach ($classIds as $classId) {
            NoticeRecipient::create([
                'notice_id' => $notice->id,
                'role' => null,
                'class_id' => $classId,
            ]);
        }
    }

    /**
     * @return list<int>
     */
    private function classIdsFor(User $user): array
    {
        if ($user->hasRole('student') && $user->student) {
            return StudentEnrollment::query()
                ->where('student_id', $user->student->id)
                ->where('status', EnrollmentStatus::Active)
                ->pluck('class_id')
                ->unique()
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        if ($user->hasRole('parent') && $user->guardian) {
            $studentIds = $user->guardian->students()->pluck('students.id');

            return StudentEnrollment::query()
                ->whereIn('student_id', $studentIds)
                ->where('status', EnrollmentStatus::Active)
                ->pluck('class_id')
                ->unique()
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        if ($user->hasAnyRole(['super_admin', 'admin', 'teacher', 'accountant'])) {
            // Staff viewing class notices: show none unless audience is all/role;
            // admins managing see everything via admin index, not this filter.
            return [];
        }

        return [];
    }
}
