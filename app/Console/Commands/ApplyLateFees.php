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

            $fee = $lateFeeService->calculate($lease, $due, $today);
            if ($fee > (float) $payment->late_fee_applied) {
                $payment->late_fee_applied = $fee;
                $payment->status = 'overdue';
                $payment->save();

                $applied++;
                $this->info("Late fee \${$fee} applied to payment #{$payment->id} (lease #{$lease->id}, type {$lease->late_fee_type})");
            }

            $currentFee = (float) $payment->late_fee_applied;
            if ($currentFee > 0 && ! $this->lateFeeNotificationWasSent($payment)) {
                try {
                    $payment->lease->tenant->notify(new LateFeeAppliedNotification($lease, $payment, $currentFee));
                    $lease->property->landlord->notify(new LateFeeAppliedNotification($lease, $payment, $currentFee));
                } catch (\Throwable $e) {
                    $this->warn("Notification failed for payment #{$payment->id}: ".$e->getMessage());
                }
            }
        }

        $this->info("Late fees applied: {$applied}");

        return self::SUCCESS;
    }

    /**
     * Whether the tenant was already told about the late fee on this payment,
     * even if the fee itself was applied elsewhere (e.g. when viewing payments).
     */
    private function lateFeeNotificationWasSent(Payment $payment): bool
    {
        return $payment->lease->tenant->notifications()
            ->where('type', LateFeeAppliedNotification::class)
            ->where('data->payment_id', $payment->id)
            ->exists();
    }
}
