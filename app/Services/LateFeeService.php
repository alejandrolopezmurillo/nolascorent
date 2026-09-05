<?php

namespace App\Services;

use App\Models\Lease;
use App\Models\Payment;
use Carbon\Carbon;

class LateFeeService
{
    /**
     * Calculate late fee for a lease given due date and actual payment date.
     */
    public function calculate(Lease $lease, Carbon $dueDate, ?Carbon $paidDate = null): float
    {
        $paidDate ??= Carbon::now();

        if ($lease->late_fee_type === 'none' || empty($lease->late_fee_amount)) {
            return 0.0;
        }

        $graceDays = (int) ($lease->grace_period_days ?? 0);
        $effectiveDue = $dueDate->copy()->addDays($graceDays)->startOfDay();
        $paidDateDay = $paidDate->copy()->startOfDay();

        if ($graceDays === 0) {
            if ($paidDateDay->lessThan($effectiveDue)) {
                return 0.0;
            }
        } else {
            if ($paidDateDay->lessThanOrEqualTo($effectiveDue)) {
                return 0.0;
            }
        }

        if ($lease->late_fee_type === 'fixed') {
            return (float) $lease->late_fee_amount;
        }

        if ($lease->late_fee_type === 'percentage') {
            $rent = (float) $lease->monthly_rent;
            $percent = (float) $lease->late_fee_amount;

            return round($rent * ($percent / 100), 2);
        }

        if ($lease->late_fee_type === 'daily') {
            $daysLate = $graceDays === 0
                ? (int) $effectiveDue->diffInDays($paidDateDay, false) + 1
                : (int) $effectiveDue->diffInDays($paidDateDay, false);

            if ($daysLate > 0) {
                return round($daysLate * (float) $lease->late_fee_amount, 2);
            }

            return 0.0;
        }

        return 0.0;
    }

    /**
     * Determine if payment is late considering grace period.
     */
    public function isLate(Lease $lease, Carbon $dueDate, ?Carbon $paidDate = null): bool
    {
        return $this->calculate($lease, $dueDate, $paidDate) > 0;
    }

    /**
     * Apply late fee to a payment model if applicable and return amount applied.
     */
    public function applyToPayment(Payment $payment): float
    {
        $lease = $payment->lease;
        $due = Carbon::parse($payment->due_date);
        $paid = $payment->payment_date ? Carbon::parse($payment->payment_date) : Carbon::now();

        $fee = $this->calculate($lease, $due, $paid);
        $payment->late_fee_applied = $fee;
        if ($fee > 0 && $payment->status === 'pending') {
            $payment->status = 'overdue';
        }
        $payment->save();

        return $fee;
    }
}
