<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\Payment;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\Messages\WhatsAppMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Tells the tenant by WhatsApp that a payment was recorded and whether anything is still owed.
 */
class PaymentReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(public Lease $lease, public Payment $payment, public float $outstandingBalance) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return WhatsAppChannel::isAvailableFor($notifiable) ? ['database', WhatsAppChannel::class] : [];
    }

    public function toWhatsApp(object $notifiable): WhatsAppMessage
    {
        $name = $notifiable->first_name ?? 'inquilino';
        $amount = number_format($this->payment->totalAmount(), 2);
        $property = $this->lease->property->name ?? 'su vivienda';
        $balance = number_format($this->outstandingBalance, 2);

        [$status, $statusEnglish] = $this->outstandingBalance > 0
            ? ["Su saldo pendiente es \${$balance}.", "Your balance due is \${$balance}."]
            : ['Usted se encuentra al día.', 'Your account is up to date.'];

        return new WhatsAppMessage(
            text: "Hola {$name}, recibimos su pago de \${$amount} correspondiente a {$property}. {$status} Gracias por su pago.\n\n"
                ."Hello {$name}, we received your payment of \${$amount} for {$property}. {$statusEnglish} Thank you for your payment.",
            template: 'payment_received',
            parameters: [
                'es' => [$name, $amount, $property, $status],
                'en' => [$name, $amount, $property, $statusEnglish],
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'payment_received',
            'lease_id' => $this->lease->id,
            'payment_id' => $this->payment->id,
            'amount' => $this->payment->totalAmount(),
            'outstanding_balance' => $this->outstandingBalance,
        ];
    }
}
