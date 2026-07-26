<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\ClassSection;
use App\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentService
{
    /**
     * @param  array{
     *     student_id: int,
     *     academic_session_id: int,
     *     class_id: int,
     *     section_id: int,
     *     roll_no: string,
     *     status?: string|EnrollmentStatus
     * }  $data
     */
    public function create(array $data): StudentEnrollment
    {
        return DB::transaction(function () use ($data) {
            $this->assertClassSectionExists($data);

            return StudentEnrollment::create([
                'student_id' => $data['student_id'],
                'academic_session_id' => $data['academic_session_id'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'roll_no' => $data['roll_no'],
                'status' => $data['status'] ?? EnrollmentStatus::Active,
            ]);
        });
    }

    /**
     * @param  array{
     *     student_id: int,
     *     academic_session_id: int,
     *     class_id: int,
     *     section_id: int,
     *     roll_no: string,
     *     status?: string|EnrollmentStatus
     * }  $data
     */
    public function update(StudentEnrollment $enrollment, array $data): StudentEnrollment
    {
        return DB::transaction(function () use ($enrollment, $data) {
            $this->assertClassSectionExists($data);

            $enrollment->update([
                'student_id' => $data['student_id'],
                'academic_session_id' => $data['academic_session_id'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'roll_no' => $data['roll_no'],
                'status' => $data['status'] ?? $enrollment->status,
            ]);

            return $enrollment->refresh();
        });
    }

    public function delete(StudentEnrollment $enrollment): void
    {
        $enrollment->delete();
    }

    /**
     * @param  array{academic_session_id: int, class_id: int, section_id: int}  $data
     */
    public function assertClassSectionExists(array $data): void
    {
        $exists = ClassSection::query()
            ->where('academic_session_id', $data['academic_session_id'])
            ->where('class_id', $data['class_id'])
            ->where('section_id', $data['section_id'])
            ->exists();

        if (! $exists) {
            throw ValidationException::withMessages([
                'class_id' => 'The selected class and section are not available for this academic session.',
            ]);
        }
    }
}
