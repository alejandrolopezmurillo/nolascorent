<?php

namespace Database\Factories;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceRequest>
 */
class MaintenanceRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'tenant_id' => Tenant::factory(),
            'lease_id' => Lease::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'emergency']),
            'status' => fake()->randomElement(['open', 'in_progress', 'completed', 'closed']),
        ];
    }
}
