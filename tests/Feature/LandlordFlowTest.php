<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandlordFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_can_manage_full_flow(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        // Create property
        $response = $this->post(route('properties.store'), [
            'name' => 'Sunset Apartments 101',
            'address' => '123 Main St',
            'city' => 'New Orleans',
            'state' => 'LA',
            'zip' => '70115',
            'property_type' => 'apartment',
            'bedrooms' => 2,
            'bathrooms' => 1,
            'monthly_rent' => 1500,
            'description' => 'Nice view',
            'status' => 'available',
        ]);
        $response->assertRedirect(route('properties.index'));
        $this->assertDatabaseHas('properties', ['name' => 'Sunset Apartments 101', 'user_id' => $landlord->id]);

        $property = Property::where('name', 'Sunset Apartments 101')->first();

        // Create tenant
        $response = $this->post(route('tenants.store'), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '555-1234',
        ]);
        $response->assertRedirect();
        $tenant = Tenant::where('email', 'john@example.com')->first();
        $this->assertNotNull($tenant->access_token);

        // Create lease with late fee per contract
        $response = $this->post(route('leases.store'), [
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'monthly_rent' => 1500,
            'security_deposit' => 1500,
            'status' => 'active',
            'late_fee_type' => 'fixed',
            'late_fee_amount' => 75,
            'grace_period_days' => 5,
            'next_due_date' => now()->addMonth()->format('Y-m-d'),
        ]);
        $response->assertRedirect(route('leases.index'));
        $lease = Lease::where('property_id', $property->id)->first();
        $this->assertEquals('fixed', $lease->late_fee_type);
        $this->assertEquals(75, (float) $lease->late_fee_amount);

        // Record payment with automatic late fee calculation
        $response = $this->post(route('payments.store'), [
            'lease_id' => $lease->id,
            'amount' => 1500,
            'due_date' => now()->subDays(10)->format('Y-m-d'),
            'payment_date' => now()->format('Y-m-d'),
            'status' => 'paid',
            'method' => 'transfer',
        ]);
        $response->assertRedirect(route('payments.index'));
        $payment = Payment::where('lease_id', $lease->id)->first();
        $this->assertEquals(75, (float) $payment->late_fee_applied);

        // Generate document
        $response = $this->post(route('documents.store'), [
            'lease_id' => $lease->id,
            'type' => 'lease',
            'data' => ['notes' => 'Test lease doc'],
        ]);
        $response->assertRedirect(route('documents.index'));
        $this->assertDatabaseHas('documents', ['lease_id' => $lease->id, 'type' => 'lease']);

        // Maintenance via tenant portal
        $this->post(route('tenant.maintenance.store', $tenant->access_token), [
            'property_id' => $property->id,
            'title' => 'Leaky faucet',
            'description' => 'Kitchen faucet leaks',
            'priority' => 'medium',
        ])->assertRedirect(route('tenant.maintenance.index', $tenant->access_token));
        $this->assertDatabaseHas('maintenance_requests', ['tenant_id' => $tenant->id, 'title' => 'Leaky faucet']);

        // Portal accessible via single link
        $response = $this->get('/tenant/'.$tenant->access_token);
        $response->assertStatus(200);
        $response->assertSee($tenant->full_name);
        $response->assertSee($property->name);

        // Dashboard loads
        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    public function test_tenant_portal_invalid_token_returns_404(): void
    {
        $response = $this->get('/tenant/invalid-token-123456');
        $response->assertStatus(404);
    }
}
