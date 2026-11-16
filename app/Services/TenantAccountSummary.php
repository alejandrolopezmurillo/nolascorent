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
     * The reply a tenant gets when they write to ask about their account, in Spanish and English.
     */
    public function replyFor(Tenant $tenant): string
    {
        $leases = $tenant->leases()->where('status', 'active')->with(['property', 'payments'])->get();

        if ($leases->isEmpty()) {
            return "Hola {$tenant->first_name}, no encontramos un contrato activo a su nombre. Comuníquese con su arrendador.\n\n"
                ."Hello {$tenant->first_name}, we could not find an active lease in your name. Please contact your landlord.";
        }

        $spanish = [];
        $english = [];

        foreach ($leases as $lease) {
            $owed = $this->outstandingBalance($lease);
            $spanish[] = $owed > 0 ? $this->overdueSection($lease, $owed, 'es') : $this->upToDateSection($lease, 'es');
            $english[] = $owed > 0 ? $this->overdueSection($lease, $owed, 'en') : $this->upToDateSection($lease, 'en');
        }

        return "Hola {$tenant->first_name}.\n\n".implode("\n\n", $spanish)
            ."\n\nHello {$tenant->first_name}.\n\n".implode("\n\n", $english)
            ."\n\nDetalle y recibos / Details and receipts: ".url('/tenant/'.$tenant->access_token);
    }

    /**
     * The reply for a number that is not registered to any tenant. It never includes account data.
     */
    public function unknownSenderReply(): string
    {
        return "Hola. No encontramos un contrato asociado a esta cuenta de WhatsApp. Si es inquilino, pida a su arrendador que registre en su ficha su número o su usuario de WhatsApp.\n\n"
            .'Hello. We could not find a lease linked to this WhatsApp account. If you are a tenant, ask your landlord to add your number or WhatsApp username to your profile.';
    }

    /**
     * @param  'es'|'en'  $language
     */
    private function overdueSection(Lease $lease, float $owed, string $language): string
    {
        $isSpanish = $language === 'es';

        $lines = $this->overduePayments($lease)->map(function (Payment $payment) use ($lease, $isSpanish): string {
            $total = $this->amountOwed($lease, $payment);
            $lateFee = round($total - (float) $payment->amount, 2);

            if ($isSpanish) {
                $line = '- Venció el '.$payment->due_date->format('d/m/Y').': $'.number_format($total, 2);

                return $lateFee > 0 ? $line.' (incluye $'.number_format($lateFee, 2).' de mora)' : $line;
            }

            $line = '- Due '.$payment->due_date->format('m/d/Y').': $'.number_format($total, 2);

            return $lateFee > 0 ? $line.' (includes a $'.number_format($lateFee, 2).' late fee)' : $line;
        });

        $heading = $isSpanish
            ? "Este es su estado de cuenta de {$lease->property->name}:"
            : "This is your account statement for {$lease->property->name}:";
        $balance = ($isSpanish ? 'Saldo pendiente: $' : 'Balance due: $').number_format($owed, 2);

        return $heading."\n".$lines->implode("\n")."\n".$balance;
    }

    /**
     * @param  'es'|'en'  $language
     */
    private function upToDateSection(Lease $lease, string $language): string
    {
        $today = Carbon::today();
        $nextCharge = $lease->payments
            ->filter(fn (Payment $payment): bool => $payment->status !== 'paid' && $payment->due_date->gte($today))
            ->sortBy('due_date')
            ->first();

        $nextDate = $nextCharge?->due_date ?? $lease->next_due_date;
        $nextAmount = number_format((float) ($nextCharge?->amount ?? $lease->monthly_rent), 2);

        if ($language === 'es') {
            $section = "Usted se encuentra al día con la renta de {$lease->property->name}.";

            return $nextDate ? $section." Próximo pago: \${$nextAmount} el ".$nextDate->format('d/m/Y').'.' : $section;
        }

        $section = "Your rent for {$lease->property->name} is up to date.";

        return $nextDate ? $section." Next payment: \${$nextAmount} on ".$nextDate->format('m/d/Y').'.' : $section;
    }
}
