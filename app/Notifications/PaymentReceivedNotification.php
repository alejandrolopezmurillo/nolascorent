<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\Payment;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\Concerns\SignsWithOwnerCompany;
use App\Notifications\Messages\WhatsAppMessage;
use App\Services\ReceiptService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

/**
 * Sends the tenant the receipt (invoice) for a recorded payment by email, with the PDF attached,
 * and by WhatsApp, with a link to the PDF, and says whether anything is still owed.
 */
class PaymentReceivedNotification extends Notification
{
    use Queueable, SignsWithOwnerCompany;

    /**
     * @param  float|null  $amountReceived  the amount just received (one installment); the charge total when not given
     */
    public function __construct(public Lease $lease, public Payment $payment, public float $outstandingBalance, public ?float $amountReceived = null) {}

    private function receivedAmount(): string
    {
        return number_format($this->amountReceived ?? $this->payment->totalAmount(), 2);
    }

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (filled($notifiable->email ?? null)) {
            $channels[] = 'mail';
        }

        if (WhatsAppChannel::isAvailableFor($notifiable)) {
            $channels[] = WhatsAppChannel::class;
        }

        return $channels;
    }

    /**
     * Public link to the receipt PDF, signed so the tenant can open it without logging in.
     */
    public function receiptUrl(): string
    {
        return route('payments.receipt', ['payment' => $this->payment, 'sig' => $this->payment->verificationHash()]);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $brand = $this->brandName();

        $name = $notifiable->first_name ?? 'inquilino';
        $amount = $this->receivedAmount();
        $property = $this->lease->property->name ?? 'su vivienda';
        $reference = $this->payment->receiptReference();
        $balance = number_format($this->outstandingBalance, 2);

        [$status, $statusEnglish] = $this->outstandingBalance > 0
            ? ["Su saldo pendiente es \${$balance}.", "Your balance due is \${$balance}."]
            : ['Usted se encuentra al día.', 'Your account is up to date.'];

        $receiptPath = app(ReceiptService::class)->generate($this->payment, true);

        return (new MailMessage)
            ->from(...$this->mailSender())
            ->subject("Recibo de pago / Payment receipt {$reference} — {$property}")
            ->greeting("Hola {$name} / Hello {$name},")
            ->line("Recibimos su pago de \${$amount} correspondiente a {$property}. {$status} Adjuntamos su recibo {$reference} en PDF.")
            ->line("We received your payment of \${$amount} for {$property}. {$statusEnglish} Your receipt {$reference} is attached as a PDF.")
            ->action('Ver recibo / View receipt', $this->receiptUrl())
            ->line('Gracias por su pago. / Thank you for your payment.')
            ->salutation($brand)
            ->attach(Storage::disk('local')->path($receiptPath), [
                'as' => 'recibo_'.$reference.'.pdf',
                'mime' => 'application/pdf',
            ]);
    }

    public function toWhatsApp(object $notifiable): WhatsAppMessage
    {
        $brand = $this->brandName();

        $name = $notifiable->first_name ?? 'inquilino';
        $amount = $this->receivedAmount();
        $property = $this->lease->property->name ?? 'su vivienda';
        $balance = number_format($this->outstandingBalance, 2);

        [$status, $statusEnglish] = $this->outstandingBalance > 0
            ? ["Su saldo pendiente es \${$balance}.", "Your balance due is \${$balance}."]
            : ['Usted se encuentra al día.', 'Your account is up to date.'];

        return new WhatsAppMessage(
            text: "Hola {$name}, recibimos su pago de \${$amount} correspondiente a {$property}. {$status} Gracias por su pago.\n\n"
                ."Hello {$name}, we received your payment of \${$amount} for {$property}. {$statusEnglish} Thank you for your payment.\n\n"
                .'Recibo / Receipt: '.$this->receiptUrl()."\n\n— {$brand}",
            template: 'payment_received',
            parameters: [
                'es' => [$name, $amount, $property, $status],
                'en' => [$name, $amount, $property, $statusEnglish],
            ],
            documentUrl: $this->receiptUrl(),
            documentFilename: 'recibo_'.$this->payment->receiptReference().'.pdf',
            company: $brand,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $brand = $this->brandName();

        return [
            'type' => 'payment_received',
            'lease_id' => $this->lease->id,
            'payment_id' => $this->payment->id,
            'amount' => $this->amountReceived ?? $this->payment->totalAmount(),
            'outstanding_balance' => $this->outstandingBalance,
        ];
    }
}
