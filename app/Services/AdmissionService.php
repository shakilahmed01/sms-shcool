<?php

namespace App\Services;

use App\Enums\AdmissionStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\StudentStatus;
use App\Models\Admission;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdmissionService
{
    public function __construct(
        private readonly StudentService $students,
        private readonly EnrollmentService $enrollments,
    ) {}

    /**
     * @param  array{
     *     first_name: string,
     *     last_name: string,
     *     dob?: ?string,
     *     gender?: ?string,
     *     blood_group?: ?string,
     *     address?: ?string,
     *     applied_class_id: int,
     *     academic_session_id: int,
     *     notes?: ?string
     * }  $data
     */
    public function create(array $data): Admission
    {
        return Admission::create([
            ...$data,
            'application_no' => $this->nextApplicationNo(),
            'status' => AdmissionStatus::Pending,
        ]);
    }

    /**
     * @param  array{
     *     first_name: string,
     *     last_name: string,
     *     dob?: ?string,
     *     gender?: ?string,
     *     blood_group?: ?string,
     *     address?: ?string,
     *     applied_class_id: int,
     *     academic_session_id: int,
     *     notes?: ?string
     * }  $data
     */
    public function update(Admission $admission, array $data): Admission
    {
        $this->assertPending($admission);

        $admission->update($data);

        return $admission->refresh();
    }

    public function delete(Admission $admission): void
    {
        $this->assertPending($admission);

        $admission->delete();
    }

    /**
     * Approve a pending application: create student + enrollment, generate admission_no.
     *
     * @param  array{section_id: int, roll_no: string, notes?: ?string}  $data
     * @return array{admission: Admission, student: Student}
     */
    public function approve(Admission $admission, User $reviewer, array $data): array
    {
        $this->assertPending($admission);

        return DB::transaction(function () use ($admission, $reviewer, $data) {
            $student = $this->students->create([
                'admission_no' => $this->nextAdmissionNo(),
                'first_name' => $admission->first_name,
                'last_name' => $admission->last_name,
                'dob' => $admission->dob?->format('Y-m-d'),
                'gender' => $admission->gender?->value,
                'blood_group' => $admission->blood_group,
                'address' => $admission->address,
                'status' => StudentStatus::Active,
            ]);

            $this->enrollments->create([
                'student_id' => $student->id,
                'academic_session_id' => $admission->academic_session_id,
                'class_id' => $admission->applied_class_id,
                'section_id' => $data['section_id'],
                'roll_no' => $data['roll_no'],
                'status' => EnrollmentStatus::Active,
            ]);

            $admission->update([
                'status' => AdmissionStatus::Approved,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'notes' => $data['notes'] ?? $admission->notes,
                'student_id' => $student->id,
            ]);

            return [
                'admission' => $admission->refresh(),
                'student' => $student,
            ];
        });
    }

    /**
     * @param  array{notes?: ?string}  $data
     */
    public function reject(Admission $admission, User $reviewer, array $data = []): Admission
    {
        $this->assertPending($admission);

        $admission->update([
            'status' => AdmissionStatus::Rejected,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'notes' => $data['notes'] ?? $admission->notes,
        ]);

        return $admission->refresh();
    }

    public function nextApplicationNo(): string
    {
        $latest = Admission::query()
            ->where('application_no', 'like', 'APP%')
            ->orderByDesc('application_no')
            ->value('application_no');

        $sequence = $latest ? ((int) substr($latest, 3)) + 1 : 1;

        return sprintf('APP%08d', $sequence);
    }

    public function nextAdmissionNo(): string
    {
        $latest = Student::withTrashed()
            ->where('admission_no', 'like', 'ADM%')
            ->orderByDesc('admission_no')
            ->value('admission_no');

        $sequence = $latest ? ((int) preg_replace('/\D+/', '', $latest)) + 1 : 1;

        return sprintf('ADM%04d', $sequence);
    }

    private function assertPending(Admission $admission): void
    {
        if (! $admission->isPending()) {
            throw ValidationException::withMessages([
                'status' => 'Only pending applications can be modified or reviewed.',
            ]);
        }
    }
}
