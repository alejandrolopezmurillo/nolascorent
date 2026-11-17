<?php

namespace App\Notifications\Channels;

use App\Models\Tenant;
use App\Notifications\Messages\WhatsAppMessage;
use App\Services\WhatsAppService;
use Illuminate\Notifications\Notification;

class WhatsAppChannel
{
    /**
     * Every notification goes out once per language, in this order.
     */
    private const LANGUAGES = ['es', 'en'];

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
        $templates = $message->template ? $this->templatesFor($message) : [];

        if ($templates === []) {
            if ($message->documentUrl) {
                $this->whatsApp->sendDocument($to, $message->documentUrl, $message->documentFilename ?? 'documento.pdf', $message->text);

                return;
            }

            $this->whatsApp->sendText($to, $message->text);

            return;
        }

        foreach ($templates as $template) {
            $this->whatsApp->sendTemplate($to, $template['name'], $template['parameters'], $template['language'], $template['document']);
        }
    }

    /**
     * One approved template per language. Returns none when any language is not configured, so the text is sent instead.
     *
     * The file goes in the header of the templates configured with a document header, so the tenant gets it once.
     *
     * @return list<array{name: string, language: string, parameters: list<string>, document: array{link: string, filename: string}|null}>
     */
    private function templatesFor(WhatsAppMessage $message): array
    {
        $templates = [];

        foreach (self::LANGUAGES as $language) {
            $name = config("services.kapso.templates.{$message->template}.{$language}");
            $parameters = $message->parameters[$language] ?? null;

            if (blank($name) || $parameters === null) {
                return [];
            }

            $hasDocumentHeader = (bool) config("services.kapso.template_documents.{$message->template}.{$language}", false);

            if (config('services.kapso.template_company') && filled($message->company)) {
                $parameters[] = (string) $message->company;
            }

            $templates[] = [
                'name' => (string) $name,
                'language' => (string) config("services.kapso.template_languages.{$language}"),
                'parameters' => $parameters,
                'document' => $hasDocumentHeader && $message->documentUrl
                    ? ['link' => $message->documentUrl, 'filename' => $message->documentFilename ?? 'documento.pdf']
                    : null,
            ];
        }

        return $templates;
    }
}
