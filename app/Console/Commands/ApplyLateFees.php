<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Notifications\LateFeeAppliedNotification;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ApplyLateFees extends Command
{
    protected $signature = 'rent:apply-late-fees';

    protected $description = 'Apply late fees per lease configuration for overdue payments';

    public function handle(LateFeeService $lateFeeService): int
    {
        $today = Carbon::today();

        $payments = Payment::with(['lease'])
            ->whereIn('status', ['pending', 'overdue'])
            ->where('due_date', '<=', $today)
            ->get();

        $applied = 0;

        foreach ($payments as $payment) {
            $lease = $payment->lease;
            if ($lease->late_fee_type === 'none') {
                continue;
            }

            $due = Carbon::parse($payment->due_date)->startOfDay();
            $grace = (int) $lease->grace_period_days;
            $effectiveDue = $due->copy()->addDays($grace);

            $isDueTodayWithZeroGrace = ($grace === 0 && $today->isSameDay($due));
            if (! $isDueTodayWithZeroGrace && $today->lessThanOrEqualTo($effectiveDue)) {
                continue;
            }

            // For fixed or percentage, skip if already applied. For daily, check if fee has increased.
            if ($lease->late_fee_type !== 'daily' && (float) $payment->late_fee_applied > 0) {
                continue;
            }

            $fee = $lateFeeService->calculate($lease, $due, $today);
            if ($fee > (float) $payment->late_fee_applied) {
                $isFirstApplication = ((float) $payment->late_fee_applied <= 0);
                $payment->late_fee_applied = $fee;
                $payment->status = 'overdue';
                $payment->save();

                if ($isFirstApplication) {
                    try {
                        $payment->lease->tenant->notify(new LateFeeAppliedNotification($lease, $payment, $fee));
                        $lease->property->landlord->notify(new LateFeeAppliedNotification($lease, $payment, $fee));
                    } catch (\Throwable $e) {
                        $this->warn("Notification failed for payment #{$payment->id}: ".$e->getMessage());
                    }
                }

                $applied++;
                $this->info("Late fee \${$fee} applied to payment #{$payment->id} (lease #{$lease->id}, type {$lease->late_fee_type})");
            }
        }

        $this->info("Late fees applied: {$applied}");

        return self::SUCCESS;
    }
}
