<?php

namespace App\Notifications;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Tenant;
use App\Notifications\Concerns\SignsWithOwnerCompany;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LateFeeAppliedNotification extends Notification
{
    use Queueable, SignsWithOwnerCompany;

    public function __construct(public Lease $lease, public Payment $payment, public float $lateFee) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $brand = $this->brandName();

        $recipientName = $notifiable->name ?? $notifiable->full_name ?? 'Tenant / Arrendatario';
        $formattedFee = number_format($this->lateFee, 2);
        $dueDateUs = $this->payment->due_date->format('m/d/Y');
        $dueDateLatam = $this->payment->due_date->format('m/d/Y');
        $propertyName = $this->lease->property->name ?? 'Propiedad';
        $graceDays = (int) $this->lease->grace_period_days;
        $feeType = $this->lease->late_fee_type ?? 'standard';
        $feeAmount = $this->lease->late_fee_amount;
        $isLandlord = ! ($notifiable instanceof Tenant);
        $tenantName = $this->lease->tenant?->full_name ?? 'Inquilino';

        if ($isLandlord) {
            return (new MailMessage)
                ->from(...$this->mailSender())
                ->subject('[Copia Administración] Recargo por Mora Aplicado — Inquilino: '.$tenantName.' — '.$propertyName)
                ->greeting('Hello / Estimado(a) Administrador(a) '.$recipientName.',')
                ->line('Late Fee Applied (Admin Copy): A late fee of $'.$formattedFee.' has been applied to tenant '.$tenantName.' for payment due '.$dueDateUs.' on '.$propertyName.'.')
                ->line('Copia Administrativa — Recargo por Mora: El sistema ha aplicado automáticamente un recargo por mora de $'.$formattedFee.' a la cuenta del inquilino '.$tenantName.' por su renta vencida el '.$dueDateLatam.' en '.$propertyName.'.')
                ->action('Ver Cobro en Panel / View Payment', route('payments.show', $this->payment))
                ->line('Automated property management monitoring / Monitoreo automático en '.$brand.'.');
        }

        return (new MailMessage)
            ->from(...$this->mailSender())
            ->subject('Late Fee Applied / Recargo por Mora Aplicado — '.$propertyName)
            ->greeting('Hello / Estimado(a) '.$recipientName.',')
            ->line('A late fee of $'.$formattedFee.' has been applied to your payment due '.$dueDateUs.'. (Fee type: '.$feeType.', amount: $'.$feeAmount.', after '.$graceDays.' days grace).')
            ->line('Se ha aplicado un recargo por mora de $'.$formattedFee.' a su pago correspondiente al vencimiento del '.$dueDateLatam.'. (Tipo de recargo: '.$feeType.', valor base: $'.$feeAmount.', tras '.$graceDays.' días de gracia).')
            ->action('View Portal / Ver Portal', url('/tenant/'.$this->lease->tenant->access_token))
            ->line('Thank you. / Muchas gracias por su colaboración.');
    }

    public function toArray(object $notifiable): array
    {
        $brand = $this->brandName();

        return [
            'type' => 'late_fee_applied',
            'lease_id' => $this->lease->id,
            'payment_id' => $this->payment->id,
            'late_fee' => $this->lateFee,
            'message_en' => 'Late fee of $'.number_format($this->lateFee, 2).' applied to payment due '.$this->payment->due_date->format('m/d/Y'),
            'message_es' => 'Recargo por mora de $'.number_format($this->lateFee, 2).' aplicado al pago vencido el '.$this->payment->due_date->format('m/d/Y'),
        ];
    }
}
