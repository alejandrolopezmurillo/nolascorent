<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true).' Property',
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->stateAbbr(),
            'zip' => fake()->postcode(),
            'property_type' => fake()->randomElement(['apartment', 'house', 'condo', 'commercial', 'multifamily', 'other']),
            'bedrooms' => fake()->numberBetween(1, 5),
            'bathrooms' => fake()->numberBetween(1, 3),
            'monthly_rent' => fake()->randomFloat(2, 500, 5000),
            'description' => fake()->sentence(),
            'image_path' => null,
            'status' => fake()->randomElement(['available', 'occupied', 'maintenance']),
        ];
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'available']);
    }

    public function occupied(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'occupied']);
    }
}
