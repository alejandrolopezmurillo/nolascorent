<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Models\Payment;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateMonthlyCharges extends Command
{
    protected $signature = 'rent:generate-monthly 
                            {--month= : Target month (1-12, defaults to current month)} 
                            {--year= : Target year (YYYY, defaults to current year)} 
                            {--due-day=5 : Day of month when rent is due (defaults to 5)}';

    protected $description = 'Generate monthly rent charges for active leases (defaults due on day 5)';

    public function handle(LateFeeService $lateFeeService): int
    {
        $year = (int) ($this->option('year') ?: Carbon::now()->year);
        $month = (int) ($this->option('month') ?: Carbon::now()->month);
        $dueDay = (int) ($this->option('due-day') ?: 5);

        if ($month < 1 || $month > 12 || $dueDay < 1 || $dueDay > 31) {
            $this->error('Mes o día de vencimiento inválido: use --month entre 1 y 12 y --due-day entre 1 y 31.');

            return self::FAILURE;
        }

        $dueDate = Lease::dueDateFor($year, $month, $dueDay);
        $today = Carbon::today();

        $this->info("Generando cobros de arrendamiento para {$dueDate->format('Y-m-d')} (vencimiento día {$dueDay})...");

        $activeLeases = Lease::with(['property', 'tenant'])
            ->where('status', 'active')
            ->get();

        $generated = 0;
        $skipped = 0;

        foreach ($activeLeases as $lease) {
            if (! $lease->coversMonth($year, $month)) {
                $skipped++;

                continue;
            }

            $leaseDueDay = (int) ($lease->due_day ?: $dueDay);
            $leaseDueDate = Lease::dueDateFor($year, $month, $leaseDueDay);

            // Check if payment already exists for this lease in the same year and month
            $exists = Payment::where('lease_id', $lease->id)
                ->whereYear('due_date', $year)
                ->whereMonth('due_date', $month)
                ->exists();

            if ($exists) {
                $skipped++;

                continue;
            }

            $payment = Payment::create([
                'lease_id' => $lease->id,
                'amount' => $lease->monthly_rent,
                'due_date' => $leaseDueDate->format('Y-m-d'),
                'status' => 'pending',
                'late_fee_applied' => 0.00,
                'notes' => 'Cobro mensual automático - Mes '.$leaseDueDate->translatedFormat('F Y'),
            ]);

            // If due date has arrived/passed and late fee applies
            if ($today->greaterThanOrEqualTo($leaseDueDate)) {
                $fee = $lateFeeService->calculate($lease, $leaseDueDate, $today);
                if ($fee > 0) {
                    $payment->late_fee_applied = $fee;
                    $payment->status = 'overdue';
                    $payment->save();
                }
            }

            // Update next due date on lease to next month's due day
            $nextMonth = $leaseDueDate->copy()->addMonthNoOverflow();
            $lease->next_due_date = Lease::dueDateFor($nextMonth->year, $nextMonth->month, $leaseDueDay)->format('Y-m-d');
            $lease->save();

            $generated++;
            $this->line("Cobro creado para contrato #{$lease->id} - {$lease->property->name} ({$lease->tenant->full_name}) por \${$lease->monthly_rent}");
        }

        $this->info("Proceso completado: {$generated} cobros generados, {$skipped} omitidos (ya existentes o fuera de la vigencia del contrato).");

        return self::SUCCESS;
    }
}
