<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class KapsoWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-11-10 12:00:00');

        config(['services.kapso' => [
            'api_key' => 'test-key',
            'phone_number_id' => '123456789',
            'base_url' => 'https://api.kapso.ai/meta/whatsapp/v24.0',
            'webhook_secret' => 'hook-secret',
            'default_country_code' => '1',
            'template_language' => 'es',
            'templates' => ['rent_due' => null, 'past_due' => null, 'payment_received' => null],
        ]]);

        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.reply']]])]);

        $property = Property::factory()->create(['name' => 'Torre Diamante 4B']);
        $this->tenant = Tenant::factory()->create(['first_name' => 'Elena', 'last_name' => 'Rios', 'phone' => '+1 (504) 555-9876']);
        $this->lease = Lease::factory()->withoutLateFee()->create([
            'property_id' => $property->id,
            'tenant_id' => $this->tenant->id,
            'monthly_rent' => 1000,
            'status' => 'active',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'due_day' => 5,
            'next_due_date' => '2026-12-05',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function inboundMessage(string $from = '15045559876', string $text = 'Hola, ¿cuánto debo?'): array
    {
        return [
            'message' => [
                'id' => 'wamid.inbound',
                'from' => $from,
                'type' => 'text',
                'text' => ['body' => $text],
                'kapso' => ['direction' => 'inbound', 'status' => 'received'],
            ],
            'conversation' => ['id' => 'conv_1', 'phone_number' => '+'.$from, 'phone_number_id' => '123456789'],
            'is_new_conversation' => false,
            'phone_number_id' => '123456789',
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, string>  $headers
     */
    private function deliver(array $payload, array $headers = [], ?string $secret = 'hook-secret'): TestResponse
    {
        $body = json_encode($payload);

        return $this->call('POST', '/webhooks/kapso', [], [], [], $this->transformHeadersToServerVars(array_merge([
            'Content-Type' => 'application/json',
            'X-Webhook-Event' => 'whatsapp.message.received',
            'X-Webhook-Signature' => hash_hmac('sha256', $body, (string) $secret),
            'X-Idempotency-Key' => 'delivery-1',
        ], $headers)), $body);
    }

    public function test_tenant_with_overdue_rent_gets_their_balance_when_they_write(): void
    {
        Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'late_fee_applied' => 55, 'due_date' => '2026-11-05', 'status' => 'overdue', 'payment_date' => null]);

        $this->deliver($this->inboundMessage())->assertOk();

        Http::assertSent(function (Request $request): bool {
            $body = $request['text']['body'] ?? '';

            return $request['to'] === '15045559876'
                && $request['type'] === 'text'
                && str_contains($body, 'Elena')
                && str_contains($body, 'Torre Diamante 4B')
                && str_contains($body, 'Venció el 05/11/2026')
                && str_contains($body, 'Saldo pendiente: $1,055.00')
                && str_contains($body, 'Due 11/05/2026')
                && str_contains($body, 'Balance due: $1,055.00')
                && ! str_contains($body, 'Usted se encuentra al día');
        });
    }

    public function test_tenant_who_has_paid_is_told_they_are_up_to_date(): void
    {
        Payment::factory()->paid()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05', 'payment_date' => '2026-11-04']);

        $this->deliver($this->inboundMessage())->assertOk();

        Http::assertSent(fn (Request $request): bool => str_contains($request['text']['body'], 'Usted se encuentra al día')
            && str_contains($request['text']['body'], 'el 05/12/2026')
            && str_contains($request['text']['body'], 'is up to date')
            && str_contains($request['text']['body'], 'on 12/05/2026'));
    }

    public function test_request_with_a_bad_signature_is_rejected(): void
    {
        $this->deliver($this->inboundMessage(), ['X-Webhook-Signature' => 'not-the-signature'])->assertUnauthorized();

        Http::assertNothingSent();
    }

    public function test_webhook_is_rejected_when_no_secret_is_configured(): void
    {
        config(['services.kapso.webhook_secret' => null]);

        $this->deliver($this->inboundMessage(), [], '')->assertUnauthorized();

        Http::assertNothingSent();
    }

    public function test_the_same_delivery_is_answered_only_once(): void
    {
        $this->deliver($this->inboundMessage())->assertOk();
        $this->deliver($this->inboundMessage())->assertOk();

        Http::assertSentCount(1);
    }

    public function test_unknown_number_gets_a_reply_without_any_account_data(): void
    {
        $this->deliver($this->inboundMessage('15550001111'))->assertOk();

        Http::assertSent(fn (Request $request): bool => $request['to'] === '15550001111'
            && ! str_contains($request['text']['body'], 'Torre Diamante 4B')
            && ! str_contains($request['text']['body'], 'Elena'));
    }

    public function test_delivery_and_outbound_events_are_ignored(): void
    {
        $outbound = $this->inboundMessage();
        $outbound['message']['kapso']['direction'] = 'outbound';

        $this->deliver($outbound, ['X-Idempotency-Key' => 'delivery-2'])->assertOk();
        $this->deliver($this->inboundMessage(), ['X-Webhook-Event' => 'whatsapp.message.delivered', 'X-Idempotency-Key' => 'delivery-3'])->assertOk();

        Http::assertNothingSent();
    }

    public function test_a_sender_stops_getting_replies_after_the_hourly_limit(): void
    {
        foreach (range(1, 8) as $attempt) {
            $this->deliver($this->inboundMessage(), ['X-Idempotency-Key' => 'delivery-limit-'.$attempt])->assertOk();
        }

        Http::assertSentCount(6);
    }

    /**
     * The shape Kapso sends when WhatsApp hides the sender's phone number behind a username.
     *
     * @return array<string, mixed>
     */
    private function usernameOnlyMessage(string $userId = 'CO.1778353523423442', string $username = 'elenarios'): array
    {
        return [
            'message' => [
                'id' => 'wamid.username',
                'from' => null,
                'from_user_id' => $userId,
                'username' => $username,
                'type' => 'text',
                'text' => ['body' => 'hola'],
                'kapso' => ['direction' => 'inbound', 'status' => 'received'],
            ],
            'conversation' => ['id' => 'conv_2', 'phone_number' => null, 'business_scoped_user_id' => $userId, 'username' => $username],
            'is_new_conversation' => false,
            'phone_number_id' => '123456789',
        ];
    }

    public function test_sender_without_a_phone_number_still_gets_a_reply(): void
    {
        $this->deliver($this->usernameOnlyMessage())->assertOk();

        Http::assertSent(fn (Request $request): bool => $request['recipient'] === 'CO.1778353523423442'
            && $request['recipient_type'] === 'individual'
            && ! isset($request['to'])
            && str_contains($request['text']['body'], 'No encontramos un contrato')
            && ! str_contains($request['text']['body'], 'Elena'));
    }

    public function test_tenant_is_recognised_by_whatsapp_username_and_remembered_by_user_id(): void
    {
        $this->tenant->update(['whatsapp_username' => '@ElenaRios']);
        Payment::factory()->paid()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05', 'payment_date' => '2026-11-04']);

        $this->deliver($this->usernameOnlyMessage(username: 'elenarios'))->assertOk();

        Http::assertSent(fn (Request $request): bool => $request['recipient'] === 'CO.1778353523423442'
            && str_contains($request['text']['body'], 'Hola Elena')
            && str_contains($request['text']['body'], 'Usted se encuentra al día'));
        $this->assertSame('elenarios', $this->tenant->fresh()->whatsapp_username);
        $this->assertSame('CO.1778353523423442', $this->tenant->fresh()->whatsapp_user_id);
    }

    public function test_remembered_user_id_matches_even_after_the_username_changes(): void
    {
        $this->tenant->forceFill(['whatsapp_user_id' => 'CO.1778353523423442'])->save();

        $this->deliver($this->usernameOnlyMessage(username: 'another_name'))->assertOk();

        Http::assertSent(fn (Request $request): bool => str_contains($request['text']['body'], 'Hola Elena'));
    }

    public function test_batched_deliveries_answer_each_sender_once(): void
    {
        $batch = [
            'type' => 'whatsapp.message.received',
            'batch' => true,
            'data' => [$this->inboundMessage(text: 'Hola'), $this->inboundMessage(text: '¿Cuánto debo?')],
        ];

        $this->deliver($batch)->assertOk();

        Http::assertSentCount(1);
    }
}
