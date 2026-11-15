<?php

namespace App\Notifications\Messages;

/**
 * A WhatsApp notification: the plain text, plus the approved template that carries the same content.
 */
class WhatsAppMessage
{
    /**
     * @param  string  $text  Sent as free-form text when no template is configured for this message.
     * @param  string|null  $template  Key under services.kapso.templates that holds the approved template name.
     * @param  list<string>  $parameters  Values for the template body placeholders, in order.
     */
    public function __construct(
        public string $text,
        public ?string $template = null,
        public array $parameters = [],
    ) {}
}
