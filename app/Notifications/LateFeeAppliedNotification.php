<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LateFeeAppliedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lease $lease, public Payment $payment, public float $lateFee) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Late Fee Applied — '.$this->lease->property->name)
            ->line('A late fee of $'.number_format($this->lateFee, 2).' has been applied to your payment due '.$this->payment->due_date->format('m/d/Y').'.')
            ->line('Fee type: '.$this->lease->late_fee_type.' ('.$this->lease->late_fee_amount.') after '.$this->lease->grace_period_days.' days grace.')
            ->action('View Portal', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Thank you.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'late_fee_applied',
            'lease_id' => $this->lease->id,
            'payment_id' => $this->payment->id,
            'late_fee' => $this->lateFee,
        ];
    }
}
