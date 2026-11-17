<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Sends WhatsApp messages through Kapso's Meta-compatible Cloud API.
 */
class WhatsAppService
{
    /**
     * Whether an API key and a sending phone number are configured.
     */
    public function isEnabled(): bool
    {
        return filled(config('services.kapso.api_key')) && filled(config('services.kapso.phone_number_id'));
    }

    /**
     * Send a free-form text. WhatsApp only delivers it within 24 hours of the customer's last message.
     */
    public function sendText(string $to, string $body): bool
    {
        return $this->send([
            ...$this->destination($to),
            'type' => 'text',
            'text' => ['body' => $body],
        ]);
    }

    /**
     * Send a PDF (or other file) by link, with the message as its caption. Like text, only within the 24-hour window.
     */
    public function sendDocument(string $to, string $link, string $filename, ?string $caption = null): bool
    {
        return $this->send([
            ...$this->destination($to),
            'type' => 'document',
            'document' => array_filter([
                'link' => $link,
                'filename' => $filename,
                'caption' => $caption !== null ? mb_substr($caption, 0, 1024) : null,
            ]),
        ]);
    }

    /**
     * Send an approved template, which WhatsApp delivers at any time.
     *
     * @param  list<string>  $parameters  Values for the template body placeholders, in order.
     * @param  array{link: string, filename: string}|null  $headerDocument  File for a template whose header is a document.
     */
    public function sendTemplate(string $to, string $template, array $parameters = [], ?string $language = null, ?array $headerDocument = null): bool
    {
        $components = $parameters === [] ? [] : [[
            'type' => 'body',
            'parameters' => array_map(
                fn (string $value): array => ['type' => 'text', 'text' => $value],
                array_values($parameters),
            ),
        ]];

        if ($headerDocument !== null) {
            array_unshift($components, [
                'type' => 'header',
                'parameters' => [['type' => 'document', 'document' => $headerDocument]],
            ]);
        }

        return $this->send([
            ...$this->destination($to),
            'type' => 'template',
            'template' => [
                'name' => $template,
                'language' => ['code' => $language ?? (string) config('services.kapso.template_language', 'es')],
                'components' => $components,
            ],
        ]);
    }

    /**
     * Turn a phone number as typed by a person into international digits, or null when it cannot be one.
     */
    public function normalizePhone(?string $phone): ?string
    {
        $raw = trim((string) $phone);
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if ($digits === '') {
            return null;
        }

        $hasCountryCode = str_starts_with($raw, '+') || str_starts_with($digits, '00');

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        // A local 10-digit number gets the default country code; longer numbers already carry one (e.g. 57 for Colombia).
        if (! $hasCountryCode && strlen($digits) <= 10) {
            $countryCode = preg_replace('/\D+/', '', (string) config('services.kapso.default_country_code', '1')) ?? '';
            $digits = $countryCode.$digits;
        }

        return strlen($digits) >= 10 && strlen($digits) <= 15 ? $digits : null;
    }

    /**
     * Whether a destination is a WhatsApp business-scoped user ID (e.g. "CO.1778353523423442") rather than a phone number.
     */
    public function isBusinessScopedUserId(string $destination): bool
    {
        return preg_match('/^[A-Z]{2}\.(ENT\.)?[0-9]+$/', $destination) === 1;
    }

    /**
     * Phone numbers go in `to`; business-scoped user IDs must go in `recipient`.
     *
     * @return array<string, string>
     */
    private function destination(string $to): array
    {
        return $this->isBusinessScopedUserId($to)
            ? ['recipient_type' => 'individual', 'recipient' => $to]
            : ['to' => $to];
    }

    /**
     * Check the HMAC-SHA256 signature Kapso sends with every webhook delivery.
     */
    public function hasValidSignature(string $rawBody, ?string $signature): bool
    {
        $secret = (string) config('services.kapso.webhook_secret');

        if ($secret === '' || blank($signature)) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $rawBody, $secret), (string) $signature);
    }

    /**
     * @param  array<string, mixed>  $message
     */
    private function send(array $message): bool
    {
        if (! $this->isEnabled()) {
            return false;
        }

        $url = sprintf(
            '%s/%s/messages',
            rtrim((string) config('services.kapso.base_url'), '/'),
            config('services.kapso.phone_number_id'),
        );

        try {
            $response = Http::withHeaders(['X-API-Key' => (string) config('services.kapso.api_key')])
                ->acceptJson()
                ->asJson()
                ->connectTimeout(4)
                ->timeout(8)
                ->post($url, ['messaging_product' => 'whatsapp', ...$message]);
        } catch (ConnectionException $exception) {
            Log::warning('Kapso WhatsApp message could not be sent: connection failed.', [
                'to' => $message['to'] ?? $message['recipient'] ?? null,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }

        if ($response->failed()) {
            Log::warning('Kapso WhatsApp message was rejected.', [
                'to' => $message['to'] ?? $message['recipient'] ?? null,
                'type' => $message['type'],
                'status' => $response->status(),
                'response' => $response->json() ?? $response->body(),
            ]);

            return false;
        }

        return true;
    }
}
