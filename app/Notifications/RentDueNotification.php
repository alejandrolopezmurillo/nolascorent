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
        $recipientName = $notifiable->name ?? $notifiable->full_name ?? 'Tenant / Arrendatario';
        $formattedRent = number_format((float) $this->lease->monthly_rent, 2);
        $dueDateUs = $this->lease->next_due_date?->format('m/d/Y');
        $dueDateLatam = $this->lease->next_due_date?->format('d/m/Y');
        $propertyName = $this->lease->property->name ?? 'Propiedad';

        return (new MailMessage)
            ->subject('Rent Due Reminder / Recordatorio de Pago — '.$propertyName)
            ->greeting('Hello / Estimado(a) '.$recipientName.',')
            ->line('Your rent of $'.$formattedRent.' for '.$propertyName.' is due on '.$dueDateUs.'. Please ensure payment is processed on or before the due date.')
            ->line('Su pago de renta de $'.$formattedRent.' correspondiente a '.$propertyName.' vence el '.$dueDateLatam.'. Agradecemos gestionar su abono puntualmente para mantener su cuenta al día.')
            ->action('View Portal / Ver Portal', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Thank you for your tenancy. / Gracias por su puntualidad y preferencia.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'rent_due',
            'lease_id' => $this->lease->id,
            'property' => $this->lease->property->name,
            'amount' => $this->lease->monthly_rent,
            'due_date' => $this->lease->next_due_date?->format('Y-m-d'),
            'message_en' => 'Rent payment of $'.number_format((float) $this->lease->monthly_rent, 2).' due on '.$this->lease->next_due_date?->format('m/d/Y'),
            'message_es' => 'Pago de renta de $'.number_format((float) $this->lease->monthly_rent, 2).' vence el '.$this->lease->next_due_date?->format('d/m/Y'),
        ];
    }
}
