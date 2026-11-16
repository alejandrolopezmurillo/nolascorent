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
     * Unpaid charges that are not due yet.
     *
     * @return Collection<int, Payment>
     */
    public function upcomingPayments(Lease $lease): Collection
    {
        $today = Carbon::today();

        return $lease->payments
            ->filter(fn (Payment $payment): bool => in_array($payment->status, ['pending', 'partial'], true) && $payment->due_date->gte($today))
            ->sortBy('due_date')
            ->values();
    }

    /**
     * The reply a verified tenant gets: each active lease, its terms, and what is overdue or coming up, in Spanish and English.
     */
    public function replyFor(Tenant $tenant): string
    {
        $leases = $tenant->leases()->where('status', 'active')->with(['property', 'payments'])->get();

        if ($leases->isEmpty()) {
            return "Hola {$tenant->first_name}, no encontramos un contrato activo a su nombre. Comuníquese con su arrendador.\n\n"
                ."Hello {$tenant->first_name}, we could not find an active lease in your name. Please contact your landlord.";
        }

        $spanish = $leases->map(fn (Lease $lease): string => $this->leaseSection($lease, 'es'))->implode("\n\n");
        $english = $leases->map(fn (Lease $lease): string => $this->leaseSection($lease, 'en'))->implode("\n\n");

        return "Hola {$tenant->first_name}.\n\n".$spanish
            ."\n\nHello {$tenant->first_name}.\n\n".$english
            ."\n\nDetalle y recibos / Details and receipts: ".url('/tenant/'.$tenant->access_token);
    }

    /**
     * Asks a recognised tenant for their portal access code before sending any account data.
     */
    public function askForPortalCode(Tenant $tenant): string
    {
        return "Hola {$tenant->first_name}. Para ver sus contratos y pagos pendientes, responda con su código de acceso al portal. Lo encuentra en el mensaje de bienvenida o se lo puede dar su arrendador.\n\n"
            ."Hello {$tenant->first_name}. To see your leases and pending payments, reply with your portal access code. You can find it in your welcome message or ask your landlord for it.";
    }

    /**
     * The code was wrong, or it belongs to someone else. Never says which.
     */
    public function codeNotVerified(): string
    {
        return "No pudimos verificar el código. Revise que sea su código de acceso al portal y que escriba desde el WhatsApp registrado en su ficha.\n\n"
            .'We could not verify the code. Check that it is your portal access code and that you are writing from the WhatsApp registered on your profile.';
    }

    public function tooManyCodeAttempts(): string
    {
        return "Demasiados intentos con un código incorrecto. Por seguridad, vuelva a intentarlo en una hora o pida su código a su arrendador.\n\n"
            .'Too many attempts with a wrong code. For your security, try again in an hour or ask your landlord for your code.';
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
     * One lease: its terms, then what is overdue (with late fees), what is coming up, and the balance.
     *
     * @param  'es'|'en'  $language
     */
    private function leaseSection(Lease $lease, string $language): string
    {
        $isSpanish = $language === 'es';
        $date = fn (Carbon $value): string => $value->format($isSpanish ? 'd/m/Y' : 'm/d/Y');
        $money = fn (float $value): string => '$'.number_format($value, 2);

        $title = $lease->property->name.($lease->unit_number ? " ({$lease->unit_number})" : '');
        $lines = [
            $title,
            ($isSpanish ? 'Contrato: ' : 'Lease: ').$date($lease->start_date).' – '.$date($lease->end_date),
            ($isSpanish ? 'Renta: ' : 'Rent: ').$money((float) $lease->monthly_rent)
                .($isSpanish ? ' · vence el día '.$lease->due_day.' de cada mes' : ' · due on day '.$lease->due_day.' of each month'),
        ];

        $overdue = $this->overduePayments($lease);
        $upcoming = $this->upcomingPayments($lease);

        if ($overdue->isNotEmpty() || $upcoming->isNotEmpty()) {
            $lines[] = $isSpanish ? 'Pagos pendientes:' : 'Pending payments:';
        }

        foreach ($overdue as $payment) {
            $total = $this->amountOwed($lease, $payment);
            $lateFee = round($total - (float) $payment->amount, 2);
            $line = ($isSpanish ? '- Venció el ' : '- Due ').$date($payment->due_date).': '.$money($total);

            if ($lateFee > 0) {
                $line .= $isSpanish ? ' (incluye '.$money($lateFee).' de mora)' : ' (includes a '.$money($lateFee).' late fee)';
            }

            $lines[] = $line;
        }

        foreach ($upcoming as $payment) {
            $lines[] = ($isSpanish ? '- Vence el ' : '- Upcoming ').$date($payment->due_date).': '.$money((float) $payment->amount);
        }

        $owed = $this->outstandingBalance($lease);

        if ($owed > 0) {
            $lines[] = ($isSpanish ? 'Saldo pendiente: ' : 'Balance due: ').$money($owed);

            return implode("\n", $lines);
        }

        $nextDate = $upcoming->first()?->due_date ?? $lease->next_due_date;
        $nextAmount = (float) ($upcoming->first()?->amount ?? $lease->monthly_rent);

        $lines[] = $isSpanish
            ? 'Usted se encuentra al día.'.($nextDate ? ' Próximo pago: '.$money($nextAmount).' el '.$date($nextDate).'.' : '')
            : 'Your rent is up to date.'.($nextDate ? ' Next payment: '.$money($nextAmount).' on '.$date($nextDate).'.' : '');

        return implode("\n", $lines);
    }
}
