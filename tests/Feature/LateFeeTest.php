<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LateFeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_fixed_late_fee_applied_after_grace_period(): void
    {
        $lease = Lease::factory()->withFixedLateFee(50, 3)->create();
        $service = new LateFeeService;

        $due = Carbon::parse('2026-08-01');
        $paidOnTime = Carbon::parse('2026-08-03'); // within grace (due+3 = Aug 4)
        $paidLate = Carbon::parse('2026-08-05');

        $this->assertEquals(0.0, $service->calculate($lease, $due, $paidOnTime));
        $this->assertEquals(50.0, $service->calculate($lease, $due, $paidLate));
    }

    public function test_percentage_late_fee_calculated(): void
    {
        $lease = Lease::factory()->withPercentageLateFee(5, 3)->create([
            'monthly_rent' => 2000,
        ]);
        $service = new LateFeeService;

        $due = Carbon::parse('2026-08-01');
        $paidLate = Carbon::parse('2026-08-10');

        $this->assertEquals(100.0, $service->calculate($lease, $due, $paidLate)); // 5% of 2000
    }

    public function test_no_late_fee_when_type_none(): void
    {
        $lease = Lease::factory()->withoutLateFee()->create();
        $service = new LateFeeService;

        $due = Carbon::parse('2026-08-01');
        $paidLate = Carbon::parse('2026-09-01');

        $this->assertEquals(0.0, $service->calculate($lease, $due, $paidLate));
    }

    public function test_late_fee_configurable_per_lease(): void
    {
        $leaseA = Lease::factory()->withFixedLateFee(25, 1)->create();
        $leaseB = Lease::factory()->withFixedLateFee(100, 10)->create();
        $service = new LateFeeService;

        $due = Carbon::parse('2026-08-01');
        $paid = Carbon::parse('2026-08-05');

        // A grace 1 -> due+1 = Aug 2, paid Aug5 => late
        $this->assertEquals(25.0, $service->calculate($leaseA, $due, $paid));
        // B grace 10 -> due+10 = Aug11, paid Aug5 => not late
        $this->assertEquals(0.0, $service->calculate($leaseB, $due, $paid));
    }
}
