<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Tenant;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\Concerns\SignsWithOwnerCompany;
use App\Notifications\Messages\WhatsAppMessage;
use App\Services\TenantAccountSummary;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PastDueNotification extends Notification
{
    use Queueable, SignsWithOwnerCompany;

    public function __construct(public Lease $lease, public Payment $payment) {}

    /**
     * Rent, late fee as of today, what was already paid and what is still owed for this charge.
     *
     * @return array{rent: float, lateFee: float, paid: float, owed: float, dueToday: bool}
     */
    private function amounts(): array
    {
        $this->payment->loadMissing('installments');
        $owed = app(TenantAccountSummary::class)->amountOwed($this->lease, $this->payment);
        $paid = $this->payment->installments->isNotEmpty() ? $this->payment->amountPaid() : 0.0;

        return [
            'rent' => (float) $this->payment->amount,
            'lateFee' => max(0.0, round($owed + $paid - (float) $this->payment->amount, 2)),
            'paid' => $paid,
            'owed' => $owed,
            'dueToday' => $this->payment->due_date->isToday(),
        ];
    }

    public function via(object $notifiable): array
    {
        $channels = ['mail', 'database'];

        if (WhatsAppChannel::isAvailableFor($notifiable)) {
            $channels[] = WhatsAppChannel::class;
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $brand = $this->brandName();

        $recipientName = $notifiable->name ?? $notifiable->full_name ?? 'Tenant / Arrendatario';
        $formattedAmount = number_format((float) $this->payment->amount, 2);
        $dueDateUs = $this->payment->due_date->format('m/d/Y');
        $dueDateLatam = $this->payment->due_date->format('m/d/Y');
        $propertyName = $this->lease->property->name ?? 'Propiedad';
        $graceDays = (int) $this->lease->grace_period_days;
        $isLandlord = ! ($notifiable instanceof Tenant);
        $tenantName = $this->lease->tenant?->full_name ?? 'Inquilino';

        if ($isLandlord) {
            return (new MailMessage)
                ->from(...$this->mailSender())
                ->subject('[Copia Administración] Aviso de Mora: El Inquilino No ha Pagado — '.$tenantName.' — '.$brand.' ('.$propertyName.')')
                ->greeting('Hello / Estimado(a) Administrador(a) '.$recipientName.',')
                ->line('Overdue Rent Notice (Admin Copy): Tenant '.$tenantName.' has not paid the rent of $'.$formattedAmount.' due on '.$dueDateUs.' for '.$propertyName.'. The payment is currently past due (grace period: '.$graceDays.' days).')
                ->line('Copia Administrativa — Aviso de Cartera Vencida: Le informamos que el inquilino '.$tenantName.' no ha pagado su renta de $'.$formattedAmount.' correspondiente a '.$propertyName.', el cual venció el '.$dueDateLatam.'. Su cuenta se encuentra en mora y el sistema ha enviado el requerimiento de cobro.')
                ->action('Ver Cobro en Panel / View Payment', route('payments.show', $this->payment))
                ->line('Automated collection monitoring / Monitoreo automático de cartera en '.$brand.'.')
                ->salutation($brand);
        }

        return (new MailMessage)
            ->from(...$this->mailSender())
            ->subject($this->payment->due_date->isToday()
                ? 'Rent Due Today / Su renta vence hoy — '.$brand.' ('.$propertyName.')'
                : 'Past Due Notice: Rent Has Not Been Paid / Aviso de Pago Vencido: No ha Pagado — '.$brand.' ('.$propertyName.')')
            ->greeting('Hello / Estimado(a) '.$recipientName.',')
            ->line('Overdue Payment Notice: Our records indicate you have not paid. Your payment of $'.$formattedAmount.' due on '.$dueDateUs.' for '.$propertyName.' is past due. Late fees may apply per lease terms (grace period: '.$graceDays.' days). Please settle this balance promptly.')
            ->line('Aviso de Cobro: Su pago de $'.$formattedAmount.' con fecha límite '.$dueDateLatam.' para '.$propertyName.' no ha sido recibido y no ha pagado a la fecha, encontrándose su renta en estado vencido. Le solicitamos realizar su abono a la mayor brevedad.')
            ->line('Vencimiento / Due date: '.$dueDateUs.' · Recargo por mora / Late fee: $'.number_format($this->amounts()['lateFee'], 2).' · Total a pagar / Total due: $'.number_format($this->amounts()['owed'], 2))
            ->action('View Portal / Ver Portal ('.$brand.')', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Thank you for your prompt attention. / Agradecemos su pronta atención y regularización en '.$brand.'.')
            ->salutation($brand);
    }

    public function toWhatsApp(object $notifiable): WhatsAppMessage
    {
        $brand = $this->brandName();
        $money = fn (float $value): string => number_format($value, 2);

        $name = $notifiable->first_name ?? 'inquilino';
        $property = $this->lease->property->name ?? 'su vivienda';
        $dueDate = $this->payment->due_date->format('m/d/Y');
        $a = $this->amounts();

        [$es, $en] = $a['dueToday']
            ? ["Hola {$name}, su renta de {$property} por \${$money($a['rent'])} vence hoy {$dueDate}.", "Hello {$name}, your rent for {$property} of \${$money($a['rent'])} is due today {$dueDate}."]
            : ["Hola {$name}, su renta de {$property} por \${$money($a['rent'])} venció el {$dueDate} y aún no registramos su pago.", "Hello {$name}, your rent for {$property} of \${$money($a['rent'])} was due on {$dueDate} and we have not recorded your payment."];

        if ($a['lateFee'] > 0) {
            $es .= " Recargo por mora: \${$money($a['lateFee'])}.";
            $en .= " Late fee: \${$money($a['lateFee'])}.";
        }
        if ($a['paid'] > 0) {
            $es .= " Ya abonó \${$money($a['paid'])}.";
            $en .= " Already paid: \${$money($a['paid'])}.";
        }

        return new WhatsAppMessage(
            text: "{$es} Total a pagar: \${$money($a['owed'])}. Si ya pagó, responda a este mensaje y lo verificamos.\n\n"
                ."{$en} Total due: \${$money($a['owed'])}. If you already paid, reply to this message and we will check."."\n\n— {$brand}",
            template: 'past_due',
            parameters: [
                'es' => [$name, $property, $money($a['rent']), $dueDate, $money($a['owed'])],
                'en' => [$name, $property, $money($a['rent']), $dueDate, $money($a['owed'])],
            ],
            company: $brand,
        );
    }

    public function toArray(object $notifiable): array
    {
        $brand = $this->brandName();

        return [
            'type' => 'past_due',
            'lease_id' => $this->lease->id,
            'payment_id' => $this->payment->id,
            'amount' => $this->payment->amount,
            'due_date' => $this->payment->due_date->format('Y-m-d'),
            'message_en' => $brand.': Payment of $'.number_format((float) $this->payment->amount, 2).' due on '.$this->payment->due_date->format('m/d/Y').' has not been paid (past due)',
            'message_es' => $brand.': No ha pagado su renta de $'.number_format((float) $this->payment->amount, 2).' vencido desde el '.$this->payment->due_date->format('m/d/Y').', no ha sido recibido',
        ];
    }
}
