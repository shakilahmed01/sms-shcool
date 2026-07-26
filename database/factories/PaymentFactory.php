<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'amount' => fake()->randomFloat(2, 100, 1000),
            'method' => fake()->randomElement(PaymentMethod::cases()),
            'transaction_ref' => fake()->optional()->bothify('TXN-####'),
            'received_by' => User::factory(),
            'paid_at' => now(),
            'remarks' => null,
        ];
    }
}
