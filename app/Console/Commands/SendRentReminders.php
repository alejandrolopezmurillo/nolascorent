<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Models\Payment;
use App\Notifications\PastDueNotification;
use App\Notifications\RentDueNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendRentReminders extends Command
{
    protected $signature = 'rent:send-reminders';

    protected $description = 'Send rent due and past due reminders for leases and payments';

    public function handle(): int
    {
        $today = Carbon::today();

        // Rent due reminders: leases where next_due_date is within 3 days future
        $upcomingLeases = Lease::with(['property', 'tenant'])
            ->where('status', 'active')
            ->whereNotNull('next_due_date')
            ->whereBetween('next_due_date', [$today, $today->copy()->addDays(3)])
            ->get();

        foreach ($upcomingLeases as $lease) {
            try {
                $lease->tenant->notify(new RentDueNotification($lease));
                $lease->property->landlord->notify(new RentDueNotification($lease));
                $this->info("Rent due reminder sent for lease #{$lease->id}");
            } catch (\Throwable $e) {
                $this->warn("Failed rent due for lease #{$lease->id}: ".$e->getMessage());
            }
        }

        // Past due reminders: payments pending/overdue where due_date < today
        $overduePayments = Payment::with(['lease.property', 'lease.tenant'])
            ->whereIn('status', ['pending', 'overdue'])
            ->where('due_date', '<', $today)
            ->get();

        foreach ($overduePayments as $payment) {
            try {
                $payment->lease->tenant->notify(new PastDueNotification($payment->lease, $payment));
                $this->info("Past due reminder sent for payment #{$payment->id}");
            } catch (\Throwable $e) {
                $this->warn("Failed past due for payment #{$payment->id}: ".$e->getMessage());
            }
        }

        $this->info('Reminders sent: '.($upcomingLeases->count() + $overduePayments->count()));

        return self::SUCCESS;
    }
}
