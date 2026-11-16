<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultifamilyPropertyLeasesTest extends TestCase
{
    use RefreshDatabase;

    public function test_multifamily_property_supports_multiple_tenants_and_contracts_with_units(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        // 1. Create a multifamily property
        $property = Property::factory()->create([
            'user_id' => $landlord->id,
            'name' => 'Edificio Las Palmeras',
            'property_type' => 'multifamiliar',
            'monthly_rent' => 5000,
        ]);

        $this->assertEquals('multifamiliar', $property->property_type);

        // 2. Add first lease for unit "Apto 101" with existing tenant
        $tenant1 = Tenant::factory()->create([
            'user_id' => $landlord->id,
            'first_name' => 'Carlos',
            'last_name' => 'Gomez',
            'email' => 'carlos@example.com',
        ]);

        $response1 = $this->post(route('leases.store'), [
            'property_id' => $property->id,
            'tenant_id' => $tenant1->id,
            'unit_number' => 'Apto 101',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'monthly_rent' => 2500,
            'security_deposit' => 2500,
            'status' => 'active',
            'late_fee_type' => 'fixed',
            'late_fee_amount' => 50,
            'grace_period_days' => 5,
            'redirect_to' => 'property',
        ]);

        $response1->assertRedirect(route('properties.show', $property));
        $this->assertDatabaseHas('leases', [
            'property_id' => $property->id,
            'tenant_id' => $tenant1->id,
            'unit_number' => 'Apto 101',
            'monthly_rent' => 2500,
            'status' => 'active',
        ]);

        // 3. Add second lease for unit "Apto 102" creating a NEW tenant inline
        $response2 = $this->post(route('leases.store'), [
            'property_id' => $property->id,
            'tenant_mode' => 'new',
            'new_first_name' => 'Mariana',
            'new_last_name' => 'Silva',
            'new_email' => 'mariana@example.com',
            'new_phone' => '987654321',
            'unit_number' => 'Apto 102',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'monthly_rent' => 2500,
            'security_deposit' => 2500,
            'status' => 'active',
            'late_fee_type' => 'percentage',
            'late_fee_amount' => 5,
            'grace_period_days' => 3,
            'redirect_to' => 'property',
        ]);

        $response2->assertRedirect(route('properties.show', $property));

        $tenant2 = Tenant::where('email', 'mariana@example.com')->first();
        $this->assertNotNull($tenant2);
        $this->assertEquals('Mariana', $tenant2->first_name);

        $this->assertDatabaseHas('leases', [
            'property_id' => $property->id,
            'tenant_id' => $tenant2->id,
            'unit_number' => 'Apto 102',
            'monthly_rent' => 2500,
            'status' => 'active',
        ]);

        // Both leases must be attached to the same property
        $this->assertEquals(2, $property->leases()->count());

        // 4. Test properties.show renders both units and tenant names
        $showResponse = $this->get(route('properties.show', $property));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Edificio Las Palmeras');
        $showResponse->assertSee('Multifamiliar');
        $showResponse->assertSee('Apto 101');
        $showResponse->assertSee('Carlos Gomez');
        $showResponse->assertSee('Apto 102');
        $showResponse->assertSee('Mariana Silva');
        $showResponse->assertSee('addMultifamilyLeaseModal');

        // 5. Test leases.index shows unit badges
        $indexResponse = $this->get(route('leases.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Apto 101');
        $indexResponse->assertSee('Apto 102');

        // 6. Test updating a lease unit number
        $lease1 = Lease::where('unit_number', 'Apto 101')->first();
        $updateResponse = $this->put(route('leases.update', $lease1), [
            'property_id' => $property->id,
            'tenant_id' => $tenant1->id,
            'unit_number' => 'Apto 101-B',
            'start_date' => $lease1->start_date->format('Y-m-d'),
            'end_date' => $lease1->end_date->format('Y-m-d'),
            'monthly_rent' => 2600,
            'security_deposit' => 2500,
            'status' => 'active',
            'late_fee_type' => 'fixed',
            'late_fee_amount' => 50,
            'grace_period_days' => 5,
        ]);

        $updateResponse->assertRedirect(route('leases.index'));
        $this->assertDatabaseHas('leases', [
            'id' => $lease1->id,
            'unit_number' => 'Apto 101-B',
            'monthly_rent' => 2600,
        ]);
    }

    public function test_property_list_shows_each_propertys_current_tenants_under_it(): void
    {
        $landlord = User::factory()->create();
        $building = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Edificio 101']);
        $house = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Casa B']);

        foreach (['Ana' => 'Apto 1', 'Luis' => 'Apto 2'] as $firstName => $unit) {
            Lease::factory()->create([
                'property_id' => $building->id,
                'tenant_id' => Tenant::factory()->create(['user_id' => $landlord->id, 'first_name' => $firstName, 'last_name' => 'Perez'])->id,
                'unit_number' => $unit,
            ]);
        }
        Lease::factory()->create([
            'property_id' => $house->id,
            'tenant_id' => Tenant::factory()->create(['user_id' => $landlord->id, 'first_name' => 'Exinquilino', 'last_name' => 'Viejo'])->id,
            'status' => 'terminated',
        ]);

        $response = $this->actingAs($landlord)->get(route('properties.index'));

        $response->assertOk()
            ->assertSeeInOrder(['Edificio 101', 'Apto 1', 'Ana Perez', 'Apto 2', 'Luis Perez'])
            ->assertSee('Sin inquilinos asignados')
            ->assertDontSee('Exinquilino Viejo')
            ->assertSee(route('leases.create', ['property_id' => $building->id]), false);
    }

    public function test_new_lease_forms_leave_the_monthly_rent_empty(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id, 'property_type' => 'multifamily', 'monthly_rent' => 125]);

        $this->actingAs($landlord)->get(route('leases.create'))
            ->assertOk()
            ->assertSee('name="monthly_rent" value=""', false);

        $this->actingAs($landlord)->get(route('properties.show', $property))
            ->assertOk()
            ->assertDontSee('value="125.00" placeholder', false);
    }
}
