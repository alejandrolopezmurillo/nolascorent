<?php

namespace App\Services;

use App\Models\Lease;
use Carbon\Carbon;

class BalanceCalculator
{
    public function __construct(protected LateFeeService $lateFeeService) {}

    /**
     * Total amount due for lease: (months * rent) + late fees already applied.
     * For simplicity, months = ceil(diff between start and now or end).
     */
    public function totalDue(Lease $lease): float
    {
        $lease->loadMissing('payments');

        $paidPayments = $lease->payments->where('status', 'paid');
        $overduePayments = $lease->payments->whereIn('status', ['overdue', 'pending', 'partial']);

        // Sum of all expected rent payments: count of payments due
        // If no payments exist, fallback to calculate months elapsed
        if ($lease->payments->isEmpty()) {
            $months = $this->monthsBetween($lease->start_date, Carbon::now()->lessThan($lease->end_date) ? Carbon::now() : $lease->end_date);
            $baseDue = $months * (float) $lease->monthly_rent;
        } else {
            $baseDue = $lease->payments->sum(fn ($p) => (float) $p->amount);
        }

        $lateFees = $lease->payments->sum(fn ($p) => (float) $p->late_fee_applied);

        // Also calculate pending late fees for overdue unpaid payments
        foreach ($overduePayments as $payment) {
            if ((float) $payment->late_fee_applied === 0.0) {
                $due = Carbon::parse($payment->due_date);
                $lateFees += $this->lateFeeService->calculate($lease, $due, Carbon::now());
            }
        }

        return round($baseDue + $lateFees, 2);
    }

    public function totalPaid(Lease $lease): float
    {
        $lease->loadMissing('payments');

        return round($lease->payments->where('status', 'paid')->sum(fn ($p) => (float) $p->amount + (float) $p->late_fee_applied), 2);
    }

    public function balance(Lease $lease): float
    {
        return round($this->totalDue($lease) - $this->totalPaid($lease), 2);
    }

    public function isOverdue(Lease $lease): bool
    {
        return $this->balance($lease) > 0 && $lease->payments->contains(fn ($p) => $p->status === 'overdue' || ($p->status === 'pending' && Carbon::parse($p->due_date)->isPast()));
    }

    private function monthsBetween(Carbon $start, Carbon $end): int
    {
        $months = $start->diffInMonths($end);
        // If there's any remaining days, count as extra month
        $remainder = $start->copy()->addMonths($months);
        if ($remainder->lessThan($end)) {
            $months++;
        }

        return max(1, $months);
    }
}
