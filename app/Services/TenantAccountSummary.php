<?php

namespace App\Services;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Answers "how much do I owe?" for a tenant, in the words sent back over WhatsApp.
 */
class TenantAccountSummary
{
    public function __construct(protected LateFeeService $lateFees) {}

    /**
     * Unpaid charges whose due date has already passed.
     *
     * @return Collection<int, Payment>
     */
    public function overduePayments(Lease $lease): Collection
    {
        $today = Carbon::today();

        return $lease->payments
            ->filter(fn (Payment $payment): bool => $payment->status === 'overdue'
                || (in_array($payment->status, ['pending', 'partial'], true) && $payment->due_date->lt($today)))
            ->sortBy('due_date')
            ->values();
    }

    /**
     * Amount owed for a charge today, including the late fee the lease sets.
     */
    public function amountOwed(Lease $lease, Payment $payment): float
    {
        $lateFee = max(
            (float) $payment->late_fee_applied,
            $this->lateFees->calculate($lease, Carbon::parse($payment->due_date), Carbon::now()),
        );

        return round((float) $payment->amount + $lateFee, 2);
    }

    /**
     * Total owed across every overdue charge of the lease.
     */
    public function outstandingBalance(Lease $lease): float
    {
        return round($this->overduePayments($lease)->sum(fn (Payment $payment): float => $this->amountOwed($lease, $payment)), 2);
    }

    /**
     * The reply a tenant gets when they write to ask about their account.
     */
    public function replyFor(Tenant $tenant): string
    {
        $leases = $tenant->leases()->where('status', 'active')->with(['property', 'payments'])->get();

        if ($leases->isEmpty()) {
            return "Hola {$tenant->first_name}, no encontramos un contrato activo a su nombre. Comuníquese con su arrendador.\n\n"
                .'English: we could not find an active lease in your name. Please contact your landlord.';
        }

        $totalOwed = 0.0;
        $sections = [];

        foreach ($leases as $lease) {
            $owed = $this->outstandingBalance($lease);
            $totalOwed += $owed;
            $sections[] = $owed > 0 ? $this->overdueSection($lease, $owed) : $this->upToDateSection($lease);
        }

        $english = $totalOwed > 0
            ? 'English: your balance due is $'.number_format($totalOwed, 2).'.'
            : 'English: your account is up to date.';

        return "Hola {$tenant->first_name}.\n\n".implode("\n\n", $sections)
            ."\n\nConsulte el detalle y sus recibos en su portal: ".url('/tenant/'.$tenant->access_token)
            ."\n\n".$english;
    }

    /**
     * The reply for a number that is not registered to any tenant. It never includes account data.
     */
    public function unknownSenderReply(): string
    {
        return "Hola. No encontramos un contrato asociado a este número de WhatsApp. Si es inquilino, pida a su arrendador que registre este número en su ficha.\n\n"
            .'English: we could not find a lease linked to this WhatsApp number. Ask your landlord to add it to your profile.';
    }

    private function overdueSection(Lease $lease, float $owed): string
    {
        $lines = $this->overduePayments($lease)->map(function (Payment $payment) use ($lease): string {
            $total = $this->amountOwed($lease, $payment);
            $lateFee = round($total - (float) $payment->amount, 2);
            $line = '- Venció el '.$payment->due_date->format('d/m/Y').': $'.number_format($total, 2);

            return $lateFee > 0 ? $line.' (incluye $'.number_format($lateFee, 2).' de mora)' : $line;
        });

        return "Este es su estado de cuenta de {$lease->property->name}:\n"
            .$lines->implode("\n")
            ."\nSaldo pendiente: $".number_format($owed, 2);
    }

    private function upToDateSection(Lease $lease): string
    {
        $today = Carbon::today();
        $nextCharge = $lease->payments
            ->filter(fn (Payment $payment): bool => $payment->status !== 'paid' && $payment->due_date->gte($today))
            ->sortBy('due_date')
            ->first();

        $nextDate = $nextCharge?->due_date ?? $lease->next_due_date;
        $nextAmount = (float) ($nextCharge?->amount ?? $lease->monthly_rent);

        $section = "Usted se encuentra al día con la renta de {$lease->property->name}.";

        if ($nextDate) {
            $section .= ' Próximo pago: $'.number_format($nextAmount, 2).' el '.$nextDate->format('d/m/Y').'.';
        }

        return $section;
    }
}
