<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Tenant;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\Concerns\SignsWithOwnerCompany;
use App\Notifications\Messages\WhatsAppMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PastDueNotification extends Notification
{
    use Queueable, SignsWithOwnerCompany;

    public function __construct(public Lease $lease, public Payment $payment) {}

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
            ->subject('Past Due Notice: Rent Has Not Been Paid / Aviso de Pago Vencido: No ha Pagado — '.$brand.' ('.$propertyName.')')
            ->greeting('Hello / Estimado(a) '.$recipientName.',')
            ->line('Overdue Payment Notice: Our records indicate you have not paid. Your payment of $'.$formattedAmount.' due on '.$dueDateUs.' for '.$propertyName.' is past due. Late fees may apply per lease terms (grace period: '.$graceDays.' days). Please settle this balance promptly.')
            ->line('Aviso de Cobro: Su pago de $'.$formattedAmount.' con fecha límite '.$dueDateLatam.' para '.$propertyName.' no ha sido recibido y no ha pagado a la fecha, encontrándose su renta en estado vencido. Le solicitamos realizar su abono a la mayor brevedad.')
            ->action('View Portal / Ver Portal ('.$brand.')', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Thank you for your prompt attention. / Agradecemos su pronta atención y regularización en '.$brand.'.')
            ->salutation($brand);
    }

    public function toWhatsApp(object $notifiable): WhatsAppMessage
    {
        $brand = $this->brandName();

        $name = $notifiable->first_name ?? 'inquilino';
        $property = $this->lease->property->name ?? 'su vivienda';
        $amount = number_format((float) $this->payment->amount, 2);
        $dueDate = $this->payment->due_date->format('m/d/Y');
        $dueDateUs = $this->payment->due_date->format('m/d/Y');
        $total = number_format($this->payment->totalAmount(), 2);

        return new WhatsAppMessage(
            text: "Hola {$name}, su renta de {$property} por \${$amount} venció el {$dueDate} y aún no registramos su pago. Total a pagar: \${$total}. Si ya pagó, responda a este mensaje y lo verificamos.\n\n"
                ."Hello {$name}, your rent for {$property} of \${$amount} was due on {$dueDateUs} and we have not recorded your payment. Total due: \${$total}. If you already paid, reply to this message and we will check."."\n\n— {$brand}",
            template: 'past_due',
            parameters: [
                'es' => [$name, $property, $amount, $dueDate, $total],
                'en' => [$name, $property, $amount, $dueDateUs, $total],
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
