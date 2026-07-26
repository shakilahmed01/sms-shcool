<?php

namespace App\Services;

use App\Enums\ParentRelation;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GuardianService
{
    /**
     * Form contract:
     * - name, email, password?, phone?, occupation?, address?
     * - student_ids: list of student IDs to link
     * - relations: map of student_id => relation value (optional)
     * - relation: default relation when a student has no entry in relations (default: guardian)
     *
     * @param  array{
     *     name: string,
     *     email: string,
     *     password?: string,
     *     phone?: ?string,
     *     occupation?: ?string,
     *     address?: ?string,
     *     student_ids?: list<int|string>,
     *     relations?: array<int|string, string>,
     *     relation?: string
     * }  $data
     */
    public function create(array $data): Guardian
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'] ?? 'password',
                'email_verified_at' => now(),
            ]);
            $user->assignRole('parent');

            $guardian = Guardian::create([
                'user_id' => $user->id,
                'phone' => $data['phone'] ?? null,
                'occupation' => $data['occupation'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            $this->syncStudents($guardian, $data);

            return $guardian->load('students');
        });
    }

    /**
     * @param  array{
     *     name: string,
     *     email: string,
     *     password?: ?string,
     *     phone?: ?string,
     *     occupation?: ?string,
     *     address?: ?string,
     *     student_ids?: list<int|string>,
     *     relations?: array<int|string, string>,
     *     relation?: string
     * }  $data
     */
    public function update(Guardian $guardian, array $data): Guardian
    {
        return DB::transaction(function () use ($guardian, $data) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];
            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }
            $guardian->user->update($userData);
            if (! $guardian->user->hasRole('parent')) {
                $guardian->user->assignRole('parent');
            }

            $guardian->update([
                'phone' => $data['phone'] ?? null,
                'occupation' => $data['occupation'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            if (array_key_exists('student_ids', $data)) {
                $this->syncStudents($guardian, $data);
            }

            return $guardian->refresh()->load('students');
        });
    }

    /**
     * Remove the guardian profile only; do not delete the linked user.
     */
    public function delete(Guardian $guardian): void
    {
        DB::transaction(function () use ($guardian) {
            $guardian->students()->detach();
            $guardian->delete();
        });
    }

    /**
     * @param  array{
     *     student_ids?: list<int|string>,
     *     relations?: array<int|string, string>,
     *     relation?: string
     * }  $data
     */
    public function syncStudents(Guardian $guardian, array $data): void
    {
        $studentIds = collect($data['student_ids'] ?? [])
            ->filter(fn ($id) => $id !== null && $id !== '')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $defaultRelation = $data['relation'] ?? ParentRelation::Guardian->value;
        $relations = $data['relations'] ?? [];

        $sync = [];
        foreach ($studentIds as $studentId) {
            $relation = $relations[$studentId] ?? $relations[(string) $studentId] ?? $defaultRelation;
            $sync[$studentId] = ['relation' => $relation];
        }

        $guardian->students()->sync($sync);
    }
}
