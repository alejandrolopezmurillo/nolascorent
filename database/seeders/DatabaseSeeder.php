<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $landlord = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $landlord2 = User::factory()->create([
            'name' => 'Landlord Demo',
            'email' => 'landlord@nolascorent.com',
        ]);

        // Create properties for landlord
        $properties = Property::factory()->count(3)->create(['user_id' => $landlord->id]);
        $properties2 = Property::factory()->count(2)->create(['user_id' => $landlord2->id]);

        foreach ($properties->merge($properties2) as $property) {
            $tenant = Tenant::factory()->create();
            $lease = Lease::factory()->create([
                'property_id' => $property->id,
                'tenant_id' => $tenant->id,
                'monthly_rent' => $property->monthly_rent,
            ]);

            // Payments for lease
            Payment::factory()->count(2)->create([
                'lease_id' => $lease->id,
                'amount' => $lease->monthly_rent,
            ]);
            Payment::factory()->create([
                'lease_id' => $lease->id,
                'amount' => $lease->monthly_rent,
                'status' => 'paid',
                'payment_date' => now()->subDays(5),
            ]);

            // Maintenance requests
            MaintenanceRequest::factory()->count(1)->create([
                'property_id' => $property->id,
                'tenant_id' => $tenant->id,
                'lease_id' => $lease->id,
            ]);
        }
    }
}
