<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Services\BalanceCalculator;
use App\Services\LateFeeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_balance_calculates_total_due_minus_paid(): void
    {
        $lease = Lease::factory()->withoutLateFee()->create(['monthly_rent' => 1000]);
        Payment::factory()->create(['lease_id' => $lease->id, 'amount' => 1000, 'due_date' => now()->subMonth(), 'status' => 'pending', 'late_fee_applied' => 0]);
        Payment::factory()->create(['lease_id' => $lease->id, 'amount' => 1000, 'due_date' => now(), 'status' => 'paid', 'late_fee_applied' => 0]);

        $calculator = new BalanceCalculator(new LateFeeService);

        // totalDue = 2000 (sum of payments), totalPaid = 1000 => balance 1000
        $this->assertEquals(2000.0, $calculator->totalDue($lease->fresh()));
        $this->assertEquals(1000.0, $calculator->totalPaid($lease->fresh()));
        $this->assertEquals(1000.0, $calculator->balance($lease->fresh()));
    }

    public function test_balance_includes_late_fees(): void
    {
        $lease = Lease::factory()->withFixedLateFee(50, 0)->create(['monthly_rent' => 1000]);
        Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 1000,
            'due_date' => now()->subDays(10),
            'status' => 'pending',
            'late_fee_applied' => 50,
        ]);

        $calculator = new BalanceCalculator(new LateFeeService);

        $this->assertEquals(1050.0, $calculator->totalDue($lease->fresh()));
    }
}
