<?php

namespace App\Services;

use App\Enums\StudentStatus;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentService
{
    /**
     * @param  array{
     *     admission_no: string,
     *     first_name: string,
     *     last_name: string,
     *     dob?: ?string,
     *     gender?: ?string,
     *     blood_group?: ?string,
     *     address?: ?string,
     *     status?: string|StudentStatus,
     *     email?: ?string,
     *     password?: ?string,
     *     name?: ?string,
     *     photo?: ?UploadedFile
     * }  $data
     */
    public function create(array $data): Student
    {
        return DB::transaction(function () use ($data) {
            $userId = $this->resolveOptionalUserId($data);

            $photoPath = null;
            if (! empty($data['photo']) && $data['photo'] instanceof UploadedFile) {
                $photoPath = $data['photo']->store('students', 'public');
            }

            return Student::create([
                'user_id' => $userId,
                'admission_no' => $data['admission_no'],
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'dob' => $data['dob'] ?? null,
                'gender' => $data['gender'] ?? null,
                'blood_group' => $data['blood_group'] ?? null,
                'address' => $data['address'] ?? null,
                'photo' => $photoPath,
                'status' => $data['status'] ?? StudentStatus::Active,
            ]);
        });
    }

    /**
     * @param  array{
     *     admission_no: string,
     *     first_name: string,
     *     last_name: string,
     *     dob?: ?string,
     *     gender?: ?string,
     *     blood_group?: ?string,
     *     address?: ?string,
     *     status?: string|StudentStatus,
     *     email?: ?string,
     *     password?: ?string,
     *     name?: ?string,
     *     photo?: ?UploadedFile
     * }  $data
     */
    public function update(Student $student, array $data): Student
    {
        return DB::transaction(function () use ($student, $data) {
            $userId = $this->syncOptionalUser($student, $data);

            $photoPath = $student->photo;
            if (! empty($data['photo']) && $data['photo'] instanceof UploadedFile) {
                if ($photoPath) {
                    Storage::disk('public')->delete($photoPath);
                }
                $photoPath = $data['photo']->store('students', 'public');
            }

            $student->update([
                'user_id' => $userId,
                'admission_no' => $data['admission_no'],
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'dob' => $data['dob'] ?? null,
                'gender' => $data['gender'] ?? null,
                'blood_group' => $data['blood_group'] ?? null,
                'address' => $data['address'] ?? null,
                'photo' => $photoPath,
                'status' => $data['status'] ?? $student->status,
            ]);

            return $student->refresh();
        });
    }

    public function delete(Student $student): void
    {
        $student->delete();
    }

    /**
     * @param  array{email?: ?string, password?: ?string, name?: ?string, first_name?: string, last_name?: string}  $data
     */
    private function resolveOptionalUserId(array $data): ?int
    {
        $email = isset($data['email']) ? trim((string) $data['email']) : '';

        if ($email === '') {
            return null;
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $data['name'] ?? trim(($data['first_name'] ?? '').' '.($data['last_name'] ?? '')),
                'password' => $data['password'] ?? 'password',
                'email_verified_at' => now(),
            ],
        );

        if (! $user->hasRole('student')) {
            $user->assignRole('student');
        }

        return $user->id;
    }

    /**
     * @param  array{email?: ?string, password?: ?string, name?: ?string, first_name?: string, last_name?: string}  $data
     */
    private function syncOptionalUser(Student $student, array $data): ?int
    {
        $email = array_key_exists('email', $data) ? trim((string) ($data['email'] ?? '')) : null;

        if ($email === null || $email === '') {
            return $student->user_id;
        }

        if ($student->user) {
            $userData = [
                'name' => $data['name'] ?? trim(($data['first_name'] ?? $student->first_name).' '.($data['last_name'] ?? $student->last_name)),
                'email' => $email,
            ];
            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }
            $student->user->update($userData);
            if (! $student->user->hasRole('student')) {
                $student->user->assignRole('student');
            }

            return $student->user_id;
        }

        return $this->resolveOptionalUserId($data);
    }
}
