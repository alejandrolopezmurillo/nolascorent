<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Services\TenantAccountSummary;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Receives Kapso webhooks: when a tenant writes on WhatsApp, reply with their account status.
 */
class KapsoWebhookController extends Controller
{
    private const MAX_REPLIES_PER_HOUR = 6;

    public function __invoke(Request $request, WhatsAppService $whatsApp, TenantAccountSummary $summary): JsonResponse
    {
        if (! $whatsApp->hasValidSignature($request->getContent(), $request->header('X-Webhook-Signature'))) {
            abort(401, 'Invalid webhook signature.');
        }

        if ($request->header('X-Webhook-Event') !== 'whatsapp.message.received') {
            return response()->json(['status' => 'ignored']);
        }

        $deliveryId = $request->header('X-Idempotency-Key');

        if (filled($deliveryId) && ! Cache::add('kapso:webhook:'.$deliveryId, true, now()->addDay())) {
            return response()->json(['status' => 'duplicate']);
        }

        foreach ($this->inboundSenders($request->json()->all()) as $sender) {
            // An automatic reply on the other side must not turn into an endless exchange.
            if (RateLimiter::tooManyAttempts('kapso-reply:'.$sender, self::MAX_REPLIES_PER_HOUR)) {
                continue;
            }

            RateLimiter::hit('kapso-reply:'.$sender, 3600);

            $tenant = Tenant::findByWhatsAppNumber($sender);

            $whatsApp->sendText($sender, $tenant ? $summary->replyFor($tenant) : $summary->unknownSenderReply());
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Phone numbers (digits only) that sent us a message in this delivery, each listed once.
     *
     * @param  array<string, mixed>  $payload  A single event, or a batch envelope with the events under "data".
     * @return list<string>
     */
    private function inboundSenders(array $payload): array
    {
        $events = ($payload['batch'] ?? false) ? ($payload['data'] ?? []) : [$payload];
        $senders = [];

        foreach ($events as $event) {
            $direction = data_get($event, 'message.kapso.direction', 'inbound');
            $from = data_get($event, 'message.from') ?? data_get($event, 'conversation.phone_number');
            $digits = preg_replace('/\D+/', '', (string) $from) ?? '';

            if ($direction === 'inbound' && $digits !== '') {
                $senders[$digits] = $digits;
            }
        }

        return array_values($senders);
    }
}
