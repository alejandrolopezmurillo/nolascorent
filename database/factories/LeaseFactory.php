<?php

namespace Database\Factories;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lease>
 */
class LeaseFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-6 months', 'now');
        $end = (clone $start)->modify('+12 months');

        return [
            'property_id' => Property::factory(),
            'tenant_id' => Tenant::factory(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'monthly_rent' => fake()->randomFloat(2, 800, 4000),
            'security_deposit' => fake()->randomFloat(2, 500, 3000),
            'status' => 'active',
            'late_fee_type' => fake()->randomElement(['none', 'fixed', 'percentage']),
            'late_fee_amount' => fake()->randomFloat(2, 25, 150),
            'grace_period_days' => fake()->numberBetween(1, 5),
            'next_due_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
        ];
    }

    public function withFixedLateFee(float $amount = 50, int $grace = 3): static
    {
        return $this->state(fn (array $attributes) => [
            'late_fee_type' => 'fixed',
            'late_fee_amount' => $amount,
            'grace_period_days' => $grace,
        ]);
    }

    public function withPercentageLateFee(float $percent = 5, int $grace = 3): static
    {
        return $this->state(fn (array $attributes) => [
            'late_fee_type' => 'percentage',
            'late_fee_amount' => $percent,
            'grace_period_days' => $grace,
        ]);
    }

    public function withoutLateFee(): static
    {
        return $this->state(fn (array $attributes) => [
            'late_fee_type' => 'none',
            'late_fee_amount' => null,
        ]);
    }
}
