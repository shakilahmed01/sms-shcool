<?php

namespace App\Services;

use App\Models\AcademicSession;
use Illuminate\Support\Facades\DB;

class AcademicSessionService
{
    /**
     * @param  array{name: string, start_date: string, end_date: string, is_current?: bool}  $data
     */
    public function create(array $data): AcademicSession
    {
        return DB::transaction(function () use ($data) {
            $session = AcademicSession::create([...$data, 'is_current' => false]);

            if (! empty($data['is_current'])) {
                $this->makeCurrent($session);
            }

            return $session;
        });
    }

    /**
     * @param  array{name: string, start_date: string, end_date: string, is_current?: bool}  $data
     */
    public function update(AcademicSession $session, array $data): AcademicSession
    {
        return DB::transaction(function () use ($session, $data) {
            $session->update([...$data, 'is_current' => $session->is_current]);

            if (! empty($data['is_current'])) {
                $this->makeCurrent($session);
            } elseif (array_key_exists('is_current', $data)) {
                $session->update(['is_current' => false]);
            }

            return $session;
        });
    }

    /**
     * Mark the given session as current, guaranteeing no other session is.
     */
    public function makeCurrent(AcademicSession $session): void
    {
        DB::transaction(function () use ($session) {
            AcademicSession::whereKeyNot($session->getKey())->update(['is_current' => false]);
            $session->update(['is_current' => true]);
        });
    }

    /**
     * @return array{deleted: bool, message: string}
     */
    public function delete(AcademicSession $session): array
    {
        if ($session->is_current) {
            return ['deleted' => false, 'message' => 'The current session cannot be deleted. Mark another session as current first.'];
        }

        $session->delete();

        return ['deleted' => true, 'message' => 'Session deleted.'];
    }
}
