<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiRuleLateFeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_lease_with_multiple_late_fee_rules(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $user->id]);
        $tenant = Tenant::factory()->create(['user_id' => $user->id]);

        $rules = [
            ['type' => 'daily', 'amount' => 5.00, 'grace_period_days' => 0],
            ['type' => 'fixed', 'amount' => 25.00, 'grace_period_days' => 5],
        ];

        $response = $this->actingAs($user)->post(route('leases.store'), [
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'monthly_rent' => 1200,
            'security_deposit' => 1200,
            'status' => 'active',
            'due_day' => 5,
            'late_fee_rules' => $rules,
        ]);

        $response->assertRedirect(route('leases.index'));

        $lease = Lease::first();
        $this->assertNotNull($lease);
        $this->assertCount(2, $lease->late_fee_rules);
        $this->assertEquals('daily', $lease->late_fee_rules[0]['type']);
        $this->assertEquals(5.00, $lease->late_fee_rules[0]['amount']);
        $this->assertEquals(0, $lease->late_fee_rules[0]['grace_period_days']);

        $this->assertEquals('fixed', $lease->late_fee_rules[1]['type']);
        $this->assertEquals(25.00, $lease->late_fee_rules[1]['amount']);
        $this->assertEquals(5, $lease->late_fee_rules[1]['grace_period_days']);

        // Legacy columns synced to primary rule
        $this->assertEquals('daily', $lease->late_fee_type);
        $this->assertEquals(5.00, (float) $lease->late_fee_amount);
        $this->assertEquals(0, $lease->grace_period_days);
    }

    public function test_user_can_update_lease_modifying_late_fee_rules(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $user->id]);
        $tenant = Tenant::factory()->create(['user_id' => $user->id]);

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 1000,
            'late_fee_type' => 'fixed',
            'late_fee_amount' => 50,
            'grace_period_days' => 3,
            'late_fee_rules' => [
                ['type' => 'fixed', 'amount' => 50.00, 'grace_period_days' => 3],
            ],
        ]);

        $updatedRules = [
            ['type' => 'daily', 'amount' => 10.00, 'grace_period_days' => 0],
            ['type' => 'percentage', 'amount' => 5.00, 'grace_period_days' => 7],
            ['type' => 'fixed', 'amount' => 30.00, 'grace_period_days' => 10],
        ];

        $response = $this->actingAs($user)->put(route('leases.update', $lease), [
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'start_date' => $lease->start_date->format('Y-m-d'),
            'end_date' => $lease->end_date->format('Y-m-d'),
            'monthly_rent' => 1000,
            'status' => 'active',
            'due_day' => 5,
            'late_fee_rules' => $updatedRules,
        ]);

        $response->assertRedirect(route('leases.index'));

        $lease->refresh();
        $this->assertCount(3, $lease->late_fee_rules);
        $this->assertEquals('daily', $lease->late_fee_type);
        $this->assertEquals(10.00, (float) $lease->late_fee_amount);
        $this->assertEquals(0, $lease->grace_period_days);
    }

    public function test_late_fee_service_calculates_cumulative_fees_for_multiple_rules(): void
    {
        $lease = new Lease([
            'monthly_rent' => 1000,
            'late_fee_type' => 'daily',
            'late_fee_amount' => 5,
            'grace_period_days' => 0,
            'late_fee_rules' => [
                ['type' => 'daily', 'amount' => 5.00, 'grace_period_days' => 0],
                ['type' => 'fixed', 'amount' => 20.00, 'grace_period_days' => 3],
            ],
        ]);

        $service = new LateFeeService;
        $dueDate = Carbon::create(2026, 9, 1, 0, 0, 0);

        // On due date (2026-09-01):
        // Rule 1 (daily, grace 0): applies day 1 = $5.00
        // Rule 2 (fixed, grace 3): not late yet = $0.00
        $feeDay1 = $service->calculate($lease, $dueDate, Carbon::create(2026, 9, 1, 10, 0, 0));
        $this->assertEquals(5.00, $feeDay1);

        // On day 4 (2026-09-05, 4 days late):
        // Rule 1 (daily, grace 0): 5 days total (day 1,2,3,4,5) = 5 * 5 = $25.00
        // Rule 2 (fixed $20, grace 3): 4 days > 3 days grace = $20.00
        // Total cumulative fee = $45.00
        $feeDay5 = $service->calculate($lease, $dueDate, Carbon::create(2026, 9, 5, 10, 0, 0));
        $this->assertEquals(45.00, $feeDay5);
    }

    public function test_legacy_lease_without_late_fee_rules_calculates_correctly(): void
    {
        $lease = new Lease([
            'monthly_rent' => 1000,
            'late_fee_type' => 'fixed',
            'late_fee_amount' => 35.00,
            'grace_period_days' => 2,
            'late_fee_rules' => null,
        ]);

        $service = new LateFeeService;
        $dueDate = Carbon::create(2026, 9, 1, 0, 0, 0);

        // Inside grace period: 0
        $feeInGrace = $service->calculate($lease, $dueDate, Carbon::create(2026, 9, 3, 0, 0, 0));
        $this->assertEquals(0.00, $feeInGrace);

        // After grace period: $35.00
        $feeAfterGrace = $service->calculate($lease, $dueDate, Carbon::create(2026, 9, 4, 0, 0, 0));
        $this->assertEquals(35.00, $feeAfterGrace);
    }

    public function test_lease_views_display_multi_rule_elements(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $user->id]);
        $tenant = Tenant::factory()->create(['user_id' => $user->id]);

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'late_fee_rules' => [
                ['type' => 'daily', 'amount' => 5.00, 'grace_period_days' => 0],
                ['type' => 'fixed', 'amount' => 20.00, 'grace_period_days' => 5],
            ],
        ]);

        // Create view
        $createRes = $this->actingAs($user)->get(route('leases.create'));
        $createRes->assertStatus(200);
        $createRes->assertSee('Agregar Regla de Mora');

        // Edit view
        $editRes = $this->actingAs($user)->get(route('leases.edit', $lease));
        $editRes->assertStatus(200);
        $editRes->assertSee('Agregar Regla de Mora');

        // Show view
        $showRes = $this->actingAs($user)->get(route('leases.show', $lease));
        $showRes->assertStatus(200);
        $showRes->assertSee('Política de Mora:');
        $showRes->assertSee('Regla #1:');
        $showRes->assertSee('Regla #2:');
    }
}
