<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\Tenant;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\Concerns\SignsWithOwnerCompany;
use App\Notifications\Messages\WhatsAppMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentDueNotification extends Notification
{
    use Queueable, SignsWithOwnerCompany;

    public function __construct(public Lease $lease) {}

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
        $formattedRent = number_format((float) $this->lease->monthly_rent, 2);
        $dueDateUs = $this->lease->next_due_date?->format('m/d/Y');
        $dueDateLatam = $this->lease->next_due_date?->format('m/d/Y');
        $propertyName = $this->lease->property->name ?? 'Propiedad';
        $isLandlord = ! ($notifiable instanceof Tenant);
        $tenantName = $this->lease->tenant?->full_name ?? 'Inquilino';

        if ($isLandlord) {
            return (new MailMessage)
                ->from(...$this->mailSender())
                ->subject('[Copia Administración] Recordatorio: Se Aproxima el Pago — Inquilino: '.$tenantName.' — '.$brand.' ('.$propertyName.')')
                ->greeting('Hello / Estimado(a) Administrador(a) '.$recipientName.',')
                ->line('Upcoming Rent Payment Notice (Admin Copy): Rent payment of $'.$formattedRent.' for tenant '.$tenantName.' at '.$propertyName.' is approaching and is due on '.$dueDateUs.'.')
                ->line('Copia Administrativa — Recordatorio de Renta: Se aproxima el pago de la renta mensual del inquilino '.$tenantName.' correspondiente a '.$propertyName.' por un monto de $'.$formattedRent.', con fecha límite el '.$dueDateLatam.'. El sistema ha notificado automáticamente al arrendatario.')
                ->action('Ver Contrato en Panel / View Lease', route('leases.show', $this->lease))
                ->line('Automated property management monitoring / Monitoreo automático de contratos en '.$brand.'.')
                ->salutation($brand);
        }

        return (new MailMessage)
            ->from(...$this->mailSender())
            ->subject('Rent Due Reminder: Payment Approaching / Recordatorio: Se Aproxima el Pago — '.$brand.' ('.$propertyName.')')
            ->greeting('Hello / Estimado(a) '.$recipientName.',')
            ->line('Upcoming Rent Payment Reminder: Your rent of $'.$formattedRent.' for '.$propertyName.' is approaching and is due on '.$dueDateUs.'. Please ensure payment is processed on or before the due date.')
            ->line('Recordatorio de Renta: Se aproxima el pago. Su pago de renta de $'.$formattedRent.' correspondiente a '.$propertyName.' vence el '.$dueDateLatam.'. Agradecemos gestionar su abono puntualmente para mantener su cuenta al día y evitar recargos contractuales por mora.')
            ->action('View Portal / Ver Portal ('.$brand.')', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Thank you for your tenancy. / Gracias por su puntualidad y preferencia en '.$brand.'.')
            ->salutation($brand);
    }

    public function toWhatsApp(object $notifiable): WhatsAppMessage
    {
        $brand = $this->brandName();

        $name = $notifiable->first_name ?? 'inquilino';
        $property = $this->lease->property->name ?? 'su vivienda';
        $amount = number_format((float) $this->lease->monthly_rent, 2);
        $dueDate = (string) $this->lease->next_due_date?->format('m/d/Y');
        $dueDateUs = (string) $this->lease->next_due_date?->format('m/d/Y');

        return new WhatsAppMessage(
            text: "Hola {$name}, le recordamos que su renta de {$property} por \${$amount} vence el {$dueDate}. Responda a este mensaje para consultar su estado de cuenta.\n\n"
                ."Hello {$name}, this is a reminder that your rent for {$property} of \${$amount} is due on {$dueDateUs}. Reply to this message to check your account."."\n\n— {$brand}",
            template: 'rent_due',
            parameters: [
                'es' => [$name, $property, $amount, $dueDate],
                'en' => [$name, $property, $amount, $dueDateUs],
            ],
            company: $brand,
        );
    }

    public function toArray(object $notifiable): array
    {
        $brand = $this->brandName();

        return [
            'type' => 'rent_due',
            'lease_id' => $this->lease->id,
            'property' => $this->lease->property->name,
            'amount' => $this->lease->monthly_rent,
            'due_date' => $this->lease->next_due_date?->format('Y-m-d'),
            'message_en' => $brand.': Upcoming rent payment of $'.number_format((float) $this->lease->monthly_rent, 2).' is approaching, due on '.$this->lease->next_due_date?->format('m/d/Y'),
            'message_es' => $brand.': Se aproxima el pago de su renta de $'.number_format((float) $this->lease->monthly_rent, 2).', vence el '.$this->lease->next_due_date?->format('m/d/Y'),
        ];
    }
}
