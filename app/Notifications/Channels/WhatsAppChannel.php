<?php

namespace App\Notifications\Channels;

use App\Models\Tenant;
use App\Services\WhatsAppService;
use Illuminate\Notifications\Notification;

class WhatsAppChannel
{
    public function __construct(protected WhatsAppService $whatsApp) {}

    /**
     * Whether a notification for this recipient should also go out by WhatsApp.
     */
    public static function isAvailableFor(object $notifiable): bool
    {
        return $notifiable instanceof Tenant && app(WhatsAppService::class)->isEnabled();
    }

    /**
     * Send the notification. Delivery problems are logged by the service and never interrupt the caller.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toWhatsApp')) {
            return;
        }

        $to = $notifiable->routeNotificationFor('whatsapp', $notification);

        if (blank($to)) {
            return;
        }

        $message = $notification->toWhatsApp($notifiable);
        $template = $message->template ? config('services.kapso.templates.'.$message->template) : null;

        if (filled($template)) {
            $this->whatsApp->sendTemplate($to, $template, $message->parameters);

            return;
        }

        $this->whatsApp->sendText($to, $message->text);
    }
}
