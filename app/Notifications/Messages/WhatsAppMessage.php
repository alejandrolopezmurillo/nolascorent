<?php

namespace App\Notifications\Messages;

/**
 * A WhatsApp notification: the bilingual text for free-form delivery, and the approved template to use when one is configured.
 */
class WhatsAppMessage
{
    /**
     * @param  string  $text  Sent as free-form text when the templates are not available.
     * @param  string|null  $template  Key under services.kapso.templates (rent_due, past_due or payment_received).
     * @param  array<string, list<string>>  $parameters  Template variables for each language ('es' and 'en'), in order.
     */
    public function __construct(
        public string $text,
        public ?string $template = null,
        public array $parameters = [],
    ) {}
}
