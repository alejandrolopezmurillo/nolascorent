<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\PaymentInstallment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentInstallment>
 */
class PaymentInstallmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_id' => Payment::factory(),
            'amount' => fake()->randomFloat(2, 50, 500),
            'paid_on' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'method' => fake()->randomElement(array_keys(PaymentInstallment::METHODS)),
            'reference' => fake()->optional()->numerify('REF-#####'),
        ];
    }
}
