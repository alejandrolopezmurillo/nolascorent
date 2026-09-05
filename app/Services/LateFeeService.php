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
        $paid = ($payment->status === 'paid' && $payment->payment_date)
            ? Carbon::parse($payment->payment_date)
            : Carbon::now();

        $fee = $this->calculate($lease, $due, $paid);
        $payment->late_fee_applied = $fee;
        if ($fee > 0 && $payment->status === 'pending') {
            $payment->status = 'overdue';
        }
        $payment->save();

        return $fee;
    }

    /**
     * Synchronize and apply late fees for all pending or overdue payments due on or before today.
     */
    public function syncDuePayments(?int $userId = null): void
    {
        $today = Carbon::today();

        $query = Payment::with('lease')
            ->whereIn('status', ['pending', 'overdue'])
            ->whereDate('due_date', '<=', $today);

        if ($userId !== null) {
            $query->whereHas('lease.property', fn ($q) => $q->where('user_id', $userId));
        }

        $duePayments = $query->get();

        foreach ($duePayments as $p) {
            if ($p->lease) {
                if ($p->lease->grace_period_days > 0) {
                    $p->lease->grace_period_days = 0;
                    $p->lease->save();
                }

                $evalDate = ($p->status === 'paid' && $p->payment_date)
                    ? Carbon::parse($p->payment_date)
                    : $today;

                $fee = $this->calculate($p->lease, Carbon::parse($p->due_date), $evalDate);
                if ($fee > 0 && ((float) $p->late_fee_applied !== (float) $fee || $p->status !== 'overdue')) {
                    $p->late_fee_applied = $fee;
                    $p->status = 'overdue';
                    $p->save();
                }
            }
        }
    }
}
