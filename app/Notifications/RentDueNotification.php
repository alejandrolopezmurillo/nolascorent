<?php

namespace App\Notifications;

use App\Models\Lease;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentDueNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lease $lease) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Rent Due Reminder — '.$this->lease->property->name)
            ->greeting('Hello '.$notifiable->name ?? $notifiable->full_name ?? 'Tenant,')
            ->line('Your rent of $'.number_format($this->lease->monthly_rent, 2).' for '.$this->lease->property->name.' is due on '.$this->lease->next_due_date?->format('m/d/Y').'.')
            ->action('View Portal', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Thank you for your tenancy.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'rent_due',
            'lease_id' => $this->lease->id,
            'property' => $this->lease->property->name,
            'amount' => $this->lease->monthly_rent,
            'due_date' => $this->lease->next_due_date?->format('Y-m-d'),
        ];
    }
}
