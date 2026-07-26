<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    public function definition(): array
    {
        $order = fake()->unique()->numberBetween(1, 200);

        return [
            'name' => "Class {$order}",
            'numeric_order' => min($order, 255),
        ];
    }
}
