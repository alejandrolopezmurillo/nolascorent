<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Services\BalanceCalculator;
use App\Services\LateFeeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_due_date_is_clamped_to_last_day_of_short_month(): void
    {
        $this->assertSame('2026-02-28', Lease::dueDateFor(2026, 2, 31)->format('Y-m-d'));
        $this->assertSame('2026-04-30', Lease::dueDateFor(2026, 4, 31)->format('Y-m-d'));
    }

    public function test_paid_payment_with_late_fee_leaves_no_balance(): void
    {
        $lease = Lease::factory()->withoutLateFee()->create(['monthly_rent' => 1000]);
        Payment::factory()->create(['lease_id' => $lease->id, 'amount' => 1000, 'due_date' => now()->subMonth(), 'status' => 'paid', 'late_fee_applied' => 50]);

        $this->assertEquals(0.0, (new BalanceCalculator(new LateFeeService))->balance($lease->fresh()));
    }

    public function test_tenant_cannot_create_maintenance_request_for_unrelated_property(): void
    {
        $lease = Lease::factory()->create();
        $tenant = $lease->tenant;
        $otherProperty = Property::factory()->create();

        $this->post(route('tenant.maintenance.store', $tenant->access_token), [
            'property_id' => $otherProperty->id,
            'title' => 'Leak',
            'description' => 'Water leak',
            'priority' => 'low',
        ])->assertForbidden();

        $this->assertDatabaseCount('maintenance_requests', 0);
    }

    public function test_viewing_payments_does_not_reset_lease_grace_period(): void
    {
        $lease = Lease::factory()->create(['grace_period_days' => 5]);
        Payment::factory()->create(['lease_id' => $lease->id, 'due_date' => now()->subDays(10), 'status' => 'pending']);

        $this->actingAs($lease->property->user)->get(route('payments.index'))->assertOk();

        $this->assertSame(5, (int) $lease->fresh()->grace_period_days);
    }
}
