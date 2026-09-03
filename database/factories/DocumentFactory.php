<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\Lease;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lease_id' => Lease::factory(),
            'type' => fake()->randomElement(['lease', 'addendum', 'notice']),
            'file_path' => 'documents/'.fake()->uuid().'.pdf',
            'data' => ['notes' => fake()->sentence()],
        ];
    }
}
