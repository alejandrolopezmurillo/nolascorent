<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\PastDueNotification;
use App\Notifications\RentDueNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendRentReminders extends Command
{
    protected $signature = 'rent:send-reminders 
                            {--days=7 : Number of days in advance to send upcoming rent reminders (defaults to 7)}
                            {--user= : Only process leases for properties owned by this user ID}';

    protected $description = 'Send rent due (se aproxima el pago) and past due (no ha pagado) reminders for leases and payments in Nolasco Rent';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: 7);
        $today = Carbon::today();
        $targetDate = $today->copy()->addDays($days);

        $this->info("Procesando recordatorios de Nolasco Rent (rango: hoy hasta {$targetDate->format('Y-m-d')})...");

        // Auto-synchronize next_due_date for active leases if missing or passed
        $userId = $this->option('user') ? (int) $this->option('user') : null;
        $ownedBy = fn ($q) => $q->where('user_id', $userId);

        $activeLeases = Lease::with(['property.landlord', 'tenant'])
            ->when($userId, fn ($q) => $q->whereHas('property', $ownedBy))
            ->where('status', 'active')
            ->get();

        foreach ($activeLeases as $lease) {
            $dueDay = (int) ($lease->due_day ?: 5);
            $parsedNextDue = $lease->next_due_date ? Carbon::parse($lease->next_due_date)->startOfDay() : null;

            if (! $parsedNextDue || $parsedNextDue->lt($today)) {
                $candidate = Lease::dueDateFor($today->year, $today->month, $dueDay);
                if ($candidate->lt($today)) {
                    $nextMonth = $today->copy()->startOfMonth()->addMonth();
                    $candidate = Lease::dueDateFor($nextMonth->year, $nextMonth->month, $dueDay);
                }
                $lease->next_due_date = $candidate->format('Y-m-d');
                $lease->save();
            }
        }

        // 1. Rent due reminders: leases where next_due_date is within target window
        $upcomingLeases = Lease::with(['property.landlord', 'tenant'])
            ->when($userId, fn ($q) => $q->whereHas('property', $ownedBy))
            ->where('status', 'active')
            ->whereNotNull('next_due_date')
            ->whereBetween('next_due_date', [$today, $targetDate])
            ->get();

        $upcomingCount = 0;
        foreach ($upcomingLeases as $lease) {
            if ($lease->tenant) {
                try {
                    $lease->tenant->notify(new RentDueNotification($lease));
                    $upcomingCount++;
                    $this->info("Rent due reminder sent to tenant for lease #{$lease->id} ({$lease->tenant->full_name})");
                } catch (\Throwable $e) {
                    $this->warn("Failed rent due tenant for lease #{$lease->id}: ".$e->getMessage());
                }
            }

            $adminEmail = config('mail.admin_address', 'Adelanolasco30@gmail.com');
            $landlord = $lease->property?->landlord;

            if ($landlord) {
                try {
                    $landlord->notify(new RentDueNotification($lease));
                    $this->info("Rent due copy sent to landlord for lease #{$lease->id} ({$landlord->email})");
                } catch (\Throwable $e) {
                    $this->warn("Failed rent due landlord for lease #{$lease->id}: ".$e->getMessage());
                }
            }

            if ($adminEmail && (! $landlord || strcasecmp((string) $landlord->email, (string) $adminEmail) !== 0)) {
                try {
                    $masterAdmin = User::where('email', $adminEmail)->first();
                    if ($masterAdmin) {
                        $masterAdmin->notify(new RentDueNotification($lease));
                    } else {
                        Notification::route('mail', $adminEmail)
                            ->notify(new RentDueNotification($lease));
                    }
                    $this->info("Rent due copy sent to admin ({$adminEmail}) for lease #{$lease->id}");
                } catch (\Throwable $e) {
                    $this->warn("Failed rent due admin ({$adminEmail}) for lease #{$lease->id}: ".$e->getMessage());
                }
            }
        }

        // 2. Past due reminders: payments pending/overdue where due_date < today
        $overduePayments = Payment::with(['lease.property.landlord', 'lease.tenant'])
            ->when($userId, fn ($q) => $q->whereHas('lease.property', $ownedBy))
            ->whereIn('status', ['pending', 'overdue'])
            ->where('due_date', '<', $today)
            ->get();

        $pastDueCount = 0;
        foreach ($overduePayments as $payment) {
            if ($payment->lease?->tenant) {
                try {
                    $payment->lease->tenant->notify(new PastDueNotification($payment->lease, $payment));
                    $pastDueCount++;
                    $this->info("Past due reminder sent to tenant for payment #{$payment->id} ({$payment->lease->tenant->full_name})");
                } catch (\Throwable $e) {
                    $this->warn("Failed past due tenant for payment #{$payment->id}: ".$e->getMessage());
                }
            }

            $adminEmail = config('mail.admin_address', 'Adelanolasco30@gmail.com');
            $landlord = $payment->lease?->property?->landlord;

            if ($landlord) {
                try {
                    $landlord->notify(new PastDueNotification($payment->lease, $payment));
                    $this->info("Past due copy sent to landlord for payment #{$payment->id} ({$landlord->email})");
                } catch (\Throwable $e) {
                    $this->warn("Failed past due landlord for payment #{$payment->id}: ".$e->getMessage());
                }
            }

            if ($adminEmail && (! $landlord || strcasecmp((string) $landlord->email, (string) $adminEmail) !== 0)) {
                try {
                    $masterAdmin = User::where('email', $adminEmail)->first();
                    if ($masterAdmin) {
                        $masterAdmin->notify(new PastDueNotification($payment->lease, $payment));
                    } else {
                        Notification::route('mail', $adminEmail)
                            ->notify(new PastDueNotification($payment->lease, $payment));
                    }
                    $this->info("Past due copy sent to admin ({$adminEmail}) for payment #{$payment->id}");
                } catch (\Throwable $e) {
                    $this->warn("Failed past due admin ({$adminEmail}) for payment #{$payment->id}: ".$e->getMessage());
                }
            }
        }

        $this->info('Reminders sent: '.($upcomingCount + $pastDueCount));

        return self::SUCCESS;
    }
}
