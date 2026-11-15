<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DailyLateFeeAndMonthlyGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_late_fee_calculation_with_grace_period(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        // Lease with $125 rent, daily late fee of $5/day, 10 days grace, due on the 5th
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 125.00,
            'late_fee_type' => 'daily',
            'late_fee_amount' => 5.00,
            'grace_period_days' => 10,
            'next_due_date' => '2026-09-05',
        ]);

        $service = new LateFeeService;
        $dueDate = Carbon::parse('2026-09-05');

        // On due date (Sept 5) -> $0 fee (Total: $125)
        $this->assertEquals(0.0, $service->calculate($lease, $dueDate, Carbon::parse('2026-09-05')));

        // Within grace period (Sept 15 = Sept 5 + 10 days) -> $0 fee (Total: $125)
        $this->assertEquals(0.0, $service->calculate($lease, $dueDate, Carbon::parse('2026-09-15')));

        // 1 day after grace (Sept 16) -> $5 fee (Total: 125 + 5 = 130)
        $this->assertEquals(5.0, $service->calculate($lease, $dueDate, Carbon::parse('2026-09-16')));

        // 2 days after grace (Sept 17) -> $10 fee (Total: 125 + 10 = 135)
        $this->assertEquals(10.0, $service->calculate($lease, $dueDate, Carbon::parse('2026-09-17')));

        // 3 days after grace (Sept 18) -> $15 fee (Total: 125 + 15 = 140)
        $this->assertEquals(15.0, $service->calculate($lease, $dueDate, Carbon::parse('2026-09-18')));
    }

    public function test_artisan_generate_monthly_charges_creates_payments_due_on_day_5(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-05 08:00:00'));

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 125.00,
            'status' => 'active',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'late_fee_type' => 'daily',
            'late_fee_amount' => 5.00,
            'grace_period_days' => 10,
        ]);

        $this->artisan('rent:generate-monthly', [
            '--year' => 2026,
            '--month' => 9,
            '--due-day' => 5,
        ])->assertExitCode(0);

        $payment = Payment::where('lease_id', $lease->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals(125.00, (float) $payment->amount);
        $this->assertEquals('2026-09-05', Carbon::parse($payment->due_date)->format('Y-m-d'));
        $this->assertEquals('pending', $payment->status);

        // Running again must not duplicate payment (idempotent)
        $this->artisan('rent:generate-monthly', [
            '--year' => 2026,
            '--month' => 9,
            '--due-day' => 5,
        ])->assertExitCode(0);

        $this->assertEquals(1, Payment::where('lease_id', $lease->id)->count());

        Carbon::setTestNow();
    }

    public function test_web_route_generate_monthly_charges(): void
    {
        $this->travelTo('2026-10-01 08:00:00');

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 125.00,
            'status' => 'active',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'late_fee_type' => 'daily',
            'late_fee_amount' => 5.00,
            'grace_period_days' => 10,
        ]);

        $this->actingAs($landlord);

        $response = $this->post(route('payments.generateMonthly'), [
            'year' => 2026,
            'month' => 10,
            'due_day' => 5,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $payment = Payment::where('lease_id', $lease->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals(125.00, (float) $payment->amount);
        $this->assertEquals('2026-10-05', Carbon::parse($payment->due_date)->format('Y-m-d'));
        $this->assertEquals('pending', $payment->status);
    }

    public function test_apply_late_fees_command_updates_daily_accumulated_fees(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 125.00,
            'status' => 'active',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'late_fee_type' => 'daily',
            'late_fee_amount' => 5.00,
            'grace_period_days' => 10,
        ]);

        // Payment due on Aug 5, 2026 (grace period ended on Aug 15)
        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 125.00,
            'due_date' => '2026-08-05',
            'status' => 'pending',
            'late_fee_applied' => 0.00,
        ]);

        // Travel to Aug 17 (2 days past grace: $10 fee)
        Carbon::setTestNow(Carbon::parse('2026-08-17'));

        $this->artisan('rent:apply-late-fees')->assertExitCode(0);

        $payment->refresh();
        $this->assertEquals(10.0, (float) $payment->late_fee_applied);
        $this->assertEquals('overdue', $payment->status);

        // Travel to Aug 18 (3 days past grace: $15 fee)
        Carbon::setTestNow(Carbon::parse('2026-08-18'));

        $this->artisan('rent:apply-late-fees')->assertExitCode(0);

        $payment->refresh();
        $this->assertEquals(15.0, (float) $payment->late_fee_applied);

        Carbon::setTestNow();
    }

    public function test_payment_creation_with_due_day_and_automatic_late_fee_on_due_date(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-05 10:00:00'));

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        // Lease with $125 rent, daily fee $5, 0 grace days, due_day 5
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 125.00,
            'status' => 'active',
            'due_day' => 5,
            'late_fee_type' => 'daily',
            'late_fee_amount' => 5.00,
            'grace_period_days' => 0,
        ]);

        $this->actingAs($landlord);

        // Store payment without typing due_date, but passing due_day 5, month 9, year 2026
        $response = $this->post(route('payments.store'), [
            'lease_id' => $lease->id,
            'amount' => 125.00,
            'due_day' => 5,
            'due_month' => 9,
            'due_year' => 2026,
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('payments.index'));

        $payment = Payment::where('lease_id', $lease->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals('2026-09-05', Carbon::parse($payment->due_date)->format('Y-m-d'));
        // Since due date is today and grace period is 0, late fee of $5 must be automatically applied and status becomes overdue
        $this->assertEquals(5.00, (float) $payment->late_fee_applied);
        $this->assertEquals('overdue', $payment->status);

        Carbon::setTestNow();
    }

    public function test_zero_grace_days_applies_late_fee_on_due_date_itself(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 125.00,
            'late_fee_type' => 'daily',
            'late_fee_amount' => 5.00,
            'grace_period_days' => 0,
        ]);

        $service = new LateFeeService;
        $dueDate = Carbon::parse('2026-09-05');

        // Day before due date -> 0 fee
        $this->assertEquals(0.0, $service->calculate($lease, $dueDate, Carbon::parse('2026-09-04')));

        // On due date itself -> $5 fee (1 day late with 0 grace)
        $this->assertEquals(5.0, $service->calculate($lease, $dueDate, Carbon::parse('2026-09-05')));

        // 1 day after due date -> $10 fee (2 days late)
        $this->assertEquals(10.0, $service->calculate($lease, $dueDate, Carbon::parse('2026-09-06')));
    }

    public function test_sync_preregistered_data_command(): void
    {
        $landlord = User::factory()->create(['email' => 'test@example.com']);
        $property = Property::factory()->create(['user_id' => $landlord->id, 'property_type' => 'apartment']);
        $tenant = Tenant::factory()->create();

        // Old unaligned lease
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 2000.00,
            'due_day' => 18,
            'late_fee_type' => 'fixed',
            'late_fee_amount' => 50.00,
            'grace_period_days' => 2,
        ]);

        // Old unaligned payment due on the 22nd
        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 2000.00,
            'due_date' => '2026-08-22',
            'status' => 'pending',
            'late_fee_applied' => 0.00,
        ]);

        $this->artisan('rent:sync-data')->assertExitCode(0);

        $lease->refresh();
        $this->assertEquals(5, $lease->due_day);
        $this->assertEquals('daily', $lease->late_fee_type);
        $this->assertEquals(5.00, (float) $lease->late_fee_amount);
        $this->assertEquals(0, $lease->grace_period_days);

        $payment->refresh();
        $this->assertEquals('2026-08-05', Carbon::parse($payment->due_date)->format('Y-m-d'));

        // Multifamily property created
        $multifamily = Property::where('name', 'Residencial Multifamiliar Las Palmas')->first();
        $this->assertNotNull($multifamily);
        $this->assertEquals(125.00, (float) $multifamily->monthly_rent);
        $this->assertEquals(3, $multifamily->leases()->count());
    }

    public function test_payments_index_automatically_applies_late_fee_on_due_date(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-05 10:00:00'));

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 125.00,
            'status' => 'active',
            'due_day' => 5,
            'late_fee_type' => 'daily',
            'late_fee_amount' => 5.00,
            'grace_period_days' => 0,
        ]);

        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 125.00,
            'due_date' => '2026-09-05',
            'status' => 'pending',
            'late_fee_applied' => 0.00,
        ]);

        $this->actingAs($landlord);

        $response = $this->get(route('payments.index'));
        $response->assertOk();

        $payment->refresh();
        $this->assertEquals(5.00, (float) $payment->late_fee_applied);
        $this->assertEquals('overdue', $payment->status);

        $response->assertSee('$130.00');

        Carbon::setTestNow();
    }
}
