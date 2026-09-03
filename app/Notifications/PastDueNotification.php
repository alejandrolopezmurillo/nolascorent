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
        return (new MailMessage)
            ->subject('Past Due Notice — '.$this->lease->property->name)
            ->greeting('Hello,')
            ->line('Your payment of $'.number_format($this->payment->amount, 2).' due on '.$this->payment->due_date->format('m/d/Y').' is past due.')
            ->line('Late fee may apply per your lease terms (grace '.$this->lease->grace_period_days.' days).')
            ->action('View Portal', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Please pay promptly.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'past_due',
            'lease_id' => $this->lease->id,
            'payment_id' => $this->payment->id,
            'amount' => $this->payment->amount,
            'due_date' => $this->payment->due_date->format('Y-m-d'),
        ];
    }
}
