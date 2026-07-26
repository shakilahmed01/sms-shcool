<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use App\Models\AcademicSession;
use App\Models\Invoice;
use App\Models\StudentEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $total = fake()->randomFloat(2, 500, 5000);

        return [
            'invoice_no' => 'INV'.str_pad((string) fake()->unique()->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'enrollment_id' => StudentEnrollment::factory(),
            'academic_session_id' => AcademicSession::factory(),
            'total' => $total,
            'paid' => 0,
            'due' => $total,
            'status' => InvoiceStatus::Unpaid,
            'due_date' => now()->addDays(14)->toDateString(),
        ];
    }
}
