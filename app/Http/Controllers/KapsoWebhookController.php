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

    /**
     * Wrong portal codes allowed per WhatsApp account per hour.
     */
    private const MAX_CODE_ATTEMPTS = 5;

    /**
     * How long a verified code lets the tenant keep asking without typing it again.
     */
    private const VERIFIED_MINUTES = 30;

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
            if (RateLimiter::tooManyAttempts('kapso-reply:'.$sender['address'], self::MAX_REPLIES_PER_HOUR)) {
                continue;
            }

            RateLimiter::hit('kapso-reply:'.$sender['address'], 3600);

            $tenant = Tenant::findForWhatsAppSender($sender['phone'], $sender['user_id'], $sender['username']);

            $whatsApp->sendText($sender['address'], $this->replyTo($sender, $tenant, $summary));
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Account data is only sent after the sender types a valid portal access code, from any WhatsApp.
     * The code decides whose account is shown; the registered number is only used to greet by name.
     *
     * @param  array{address: string, phone: ?string, user_id: ?string, username: ?string, text: ?string}  $sender
     */
    private function replyTo(array $sender, ?Tenant $registeredTenant, TenantAccountSummary $summary): string
    {
        $verifiedKey = 'kapso-verified:'.$sender['address'];
        $code = trim((string) $sender['text']);

        if (! $this->looksLikeACode($code)) {
            $verifiedTenant = Tenant::find(Cache::get($verifiedKey));

            if ($verifiedTenant) {
                Cache::put($verifiedKey, $verifiedTenant->id, now()->addMinutes(self::VERIFIED_MINUTES));

                return $summary->replyFor($verifiedTenant);
            }

            return $summary->askForPortalCode($registeredTenant);
        }

        $attemptsKey = 'kapso-code-attempts:'.$sender['address'];

        if (RateLimiter::tooManyAttempts($attemptsKey, self::MAX_CODE_ATTEMPTS)) {
            return $summary->tooManyCodeAttempts();
        }

        $tenant = Tenant::findByPortalCode($code);

        if (! $tenant) {
            RateLimiter::hit($attemptsKey, 3600);

            return $summary->codeNotVerified();
        }

        RateLimiter::clear($attemptsKey);
        Cache::put($verifiedKey, $tenant->id, now()->addMinutes(self::VERIFIED_MINUTES));

        return $summary->replyFor($tenant);
    }

    /**
     * A single word that contains a digit is read as a code attempt; greetings and questions are not.
     */
    private function looksLikeACode(string $text): bool
    {
        return preg_match('/^[A-Za-z0-9._-]{1,64}$/', $text) === 1 && preg_match('/\d/', $text) === 1;
    }

    /**
     * Who wrote to us in this delivery, each listed once. WhatsApp may hide the phone number of users
     * with a username, so a sender can arrive with only a business-scoped user ID.
     *
     * @param  array<string, mixed>  $payload  A single event, or a batch envelope with the events under "data".
     * @return list<array{address: string, phone: ?string, user_id: ?string, username: ?string, text: ?string}>
     */
    private function inboundSenders(array $payload): array
    {
        $events = ($payload['batch'] ?? false) ? ($payload['data'] ?? []) : [$payload];
        $senders = [];

        foreach ($events as $event) {
            if (data_get($event, 'message.kapso.direction', 'inbound') !== 'inbound') {
                continue;
            }

            $from = data_get($event, 'message.from') ?? data_get($event, 'conversation.phone_number');
            $phone = preg_replace('/\D+/', '', (string) $from) ?: null;
            $userId = data_get($event, 'message.from_user_id') ?? data_get($event, 'conversation.business_scoped_user_id');
            $userId = filled($userId) ? (string) $userId : null;
            $username = data_get($event, 'message.username') ?? data_get($event, 'conversation.username');
            $address = $phone ?? $userId;

            if ($address === null) {
                continue;
            }

            $text = data_get($event, 'message.text.body');

            $senders[$address] = [
                'address' => $address,
                'phone' => $phone,
                'user_id' => $userId,
                'username' => filled($username) ? (string) $username : null,
                'text' => is_string($text) ? $text : null,
            ];
        }

        return array_values($senders);
    }
}
