<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PastDueNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lease $lease, public Payment $payment) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $recipientName = $notifiable->name ?? $notifiable->full_name ?? 'Tenant / Arrendatario';
        $formattedAmount = number_format((float) $this->payment->amount, 2);
        $dueDateUs = $this->payment->due_date->format('m/d/Y');
        $dueDateLatam = $this->payment->due_date->format('d/m/Y');
        $propertyName = $this->lease->property->name ?? 'Propiedad';
        $graceDays = (int) $this->lease->grace_period_days;

        return (new MailMessage)
            ->subject('Past Due Notice / Aviso de Pago Vencido — '.$propertyName)
            ->greeting('Hello / Estimado(a) '.$recipientName.',')
            ->line('Your payment of $'.$formattedAmount.' due on '.$dueDateUs.' is past due. Late fees may apply per lease terms (grace period: '.$graceDays.' days). Please settle this balance promptly.')
            ->line('Su pago de $'.$formattedAmount.' con fecha límite '.$dueDateLatam.' no ha sido recibido y se encuentra vencido. Pueden aplicar recargos por mora según los términos de su contrato (período de gracia: '.$graceDays.' días). Le solicitamos realizar su abono a la mayor brevedad.')
            ->action('View Portal / Ver Portal', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Thank you for your prompt attention. / Agradecemos su pronta atención y regularización.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'past_due',
            'lease_id' => $this->lease->id,
            'payment_id' => $this->payment->id,
            'amount' => $this->payment->amount,
            'due_date' => $this->payment->due_date->format('Y-m-d'),
            'message_en' => 'Payment of $'.number_format((float) $this->payment->amount, 2).' due on '.$this->payment->due_date->format('m/d/Y').' is past due',
            'message_es' => 'Pago de $'.number_format((float) $this->payment->amount, 2).' vencido desde '.$this->payment->due_date->format('d/m/Y').' no ha sido recibido',
        ];
    }
}
