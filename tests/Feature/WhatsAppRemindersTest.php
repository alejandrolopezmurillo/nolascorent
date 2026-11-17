<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\LateFeeAppliedNotification;
use App\Notifications\PaymentReceivedNotification;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WhatsAppRemindersTest extends TestCase
{
    use RefreshDatabase;

    private const MESSAGES_URL = 'https://api.kapso.ai/meta/whatsapp/v24.0/123456789/messages';

    protected User $landlord;

    protected Tenant $tenant;

    protected Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->travelTo('2026-11-10 12:00:00');

        $this->landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $this->landlord->id, 'name' => 'Torre Diamante 4B']);
        $this->tenant = Tenant::factory()->create(['user_id' => $this->landlord->id, 'first_name' => 'Elena', 'last_name' => 'Rios', 'phone' => '(504) 555-9876']);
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

    private function enableKapso(array $overrides = []): void
    {
        config(['services.kapso' => array_merge([
            'api_key' => 'test-key',
            'phone_number_id' => '123456789',
            'base_url' => 'https://api.kapso.ai/meta/whatsapp/v24.0',
            'webhook_secret' => 'hook-secret',
            'default_country_code' => '1',
            'template_language' => 'es',
            'template_languages' => ['es' => 'es', 'en' => 'en_US'],
            'templates' => [
                'rent_due' => ['es' => null, 'en' => null],
                'past_due' => ['es' => null, 'en' => null],
                'payment_received' => ['es' => null, 'en' => null],
            ],
        ], $overrides)]);
    }

    public function test_past_due_reminder_is_sent_by_whatsapp_to_the_tenant(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        Http::assertSent(function (Request $request): bool {
            return $request->url() === self::MESSAGES_URL
                && $request->hasHeader('X-API-Key', 'test-key')
                && $request['messaging_product'] === 'whatsapp'
                && $request['to'] === '15045559876'
                && $request['type'] === 'text'
                && str_contains($request['text']['body'], 'Elena')
                && str_contains($request['text']['body'], 'Torre Diamante 4B')
                && str_contains($request['text']['body'], '1,000.00')
                && str_contains($request['text']['body'], 'venció el 11/05/2026')
                && str_contains($request['text']['body'], 'was due on 11/05/2026');
        });
        Http::assertSentCount(1);
    }

    public function test_reminder_is_sent_as_an_approved_template_in_each_language(): void
    {
        $this->enableKapso(['templates' => [
            'rent_due' => ['es' => 'renta_vence_es', 'en' => 'renta_vence_en'],
            'past_due' => ['es' => 'renta_vencida_es', 'en' => 'renta_vencida_en'],
            'payment_received' => ['es' => 'pago_recibido_es', 'en' => 'pago_recibido_en'],
        ]]);
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request): bool => $request['type'] === 'template'
            && $request['template']['name'] === 'renta_vencida_es'
            && $request['template']['language']['code'] === 'es'
            && array_column($request['template']['components'][0]['parameters'], 'text') === ['Elena', 'Torre Diamante 4B', '1,000.00', '11/05/2026', '1,000.00']);
        Http::assertSent(fn (Request $request): bool => $request['type'] === 'template'
            && $request['template']['name'] === 'renta_vencida_en'
            && $request['template']['language']['code'] === 'en_US'
            && array_column($request['template']['components'][0]['parameters'], 'text') === ['Elena', 'Torre Diamante 4B', '1,000.00', '11/05/2026', '1,000.00']);
    }

    public function test_upcoming_rent_reminder_is_sent_by_whatsapp(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        $this->lease->update(['next_due_date' => '2026-11-15']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        Http::assertSent(fn (Request $request): bool => $request['to'] === '15045559876'
            && str_contains($request['text']['body'], 'vence el 11/15/2026')
            && str_contains($request['text']['body'], 'is due on 11/15/2026')
            && str_contains($request['text']['body'], '1,000.00'));
    }

    public function test_nothing_is_sent_to_kapso_when_it_is_not_configured(): void
    {
        Http::fake();
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        Http::assertNothingSent();
        $this->assertSame(1, $this->tenant->notifications()->count());
    }

    public function test_tenant_without_phone_still_gets_the_email_reminder(): void
    {
        $this->enableKapso();
        Http::fake();
        $this->tenant->update(['phone' => null]);
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        Http::assertNothingSent();
        $this->assertSame(1, $this->tenant->notifications()->count());
    }

    public function test_a_kapso_failure_does_not_break_the_reminder_run(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['error' => 'unavailable'], 500)]);
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        $this->assertSame(1, $this->tenant->notifications()->count());
    }

    public function test_recording_a_paid_payment_tells_the_tenant_they_are_up_to_date(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);

        $this->actingAs($this->landlord)
            ->post(route('payments.store'), [
                'lease_id' => $this->lease->id,
                'amount' => 1000,
                'due_date' => '2026-11-20',
                'payment_date' => '2026-11-10',
                'status' => 'paid',
            ])
            ->assertRedirect(route('payments.index'));

        Http::assertSent(fn (Request $request): bool => $request['to'] === '15045559876'
            && str_contains($request['document']['caption'], '1,000.00')
            && str_contains($request['document']['caption'], 'Usted se encuentra al día')
            && str_contains($request['document']['caption'], 'Your account is up to date'));
        $this->assertSame(1, $this->tenant->notifications()->where('type', PaymentReceivedNotification::class)->count());
    }

    public function test_paid_payment_mentions_the_remaining_balance_when_other_rent_is_overdue(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-10-05']);
        $payment = Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05']);

        $this->actingAs($this->landlord)
            ->put(route('payments.update', $payment), [
                'lease_id' => $this->lease->id,
                'amount' => 1000,
                'due_date' => '2026-11-05',
                'payment_date' => '2026-11-05',
                'status' => 'paid',
            ])
            ->assertRedirect(route('payments.index'));

        Http::assertSent(fn (Request $request): bool => str_contains($request['document']['caption'], 'Su saldo pendiente es $1,000.00')
            && str_contains($request['document']['caption'], 'Your balance due is $1,000.00')
            && ! str_contains($request['document']['caption'], 'Usted se encuentra al día'));
    }

    public function test_editing_an_already_paid_payment_does_not_notify_again(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        $payment = Payment::factory()->paid()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05', 'payment_date' => '2026-11-05']);

        $this->actingAs($this->landlord)
            ->put(route('payments.update', $payment), [
                'lease_id' => $this->lease->id,
                'amount' => 1000,
                'due_date' => '2026-11-05',
                'payment_date' => '2026-11-05',
                'status' => 'paid',
                'notes' => 'Referencia corregida',
            ])
            ->assertRedirect(route('payments.index'));

        Http::assertNothingSent();
    }

    public function test_test_command_sends_a_template_with_its_parameters(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);

        $this->artisan('whatsapp:test', ['phone' => '+1 504 555 9876', '--template' => 'rent_due_reminder', '--param' => ['Elena', 'Torre Diamante 4B']])
            ->assertExitCode(0);

        Http::assertSent(fn (Request $request): bool => $request['to'] === '15045559876'
            && $request['template']['name'] === 'rent_due_reminder'
            && array_column($request['template']['components'][0]['parameters'], 'text') === ['Elena', 'Torre Diamante 4B']);
    }

    public function test_test_command_fails_when_kapso_is_not_configured(): void
    {
        Http::fake();

        $this->artisan('whatsapp:test', ['phone' => '+15045559876'])->assertExitCode(1);

        Http::assertNothingSent();
    }

    public function test_reminder_reaches_a_tenant_known_only_by_whatsapp_user_id(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        $this->tenant->forceFill(['phone' => null, 'whatsapp_user_id' => 'CO.1778353523423442'])->save();
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-05']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        Http::assertSent(fn (Request $request): bool => $request['recipient'] === 'CO.1778353523423442' && ! isset($request['to']));
    }

    public function test_landlord_can_save_a_tenant_whatsapp_username(): void
    {
        $this->actingAs($this->landlord)
            ->put(route('tenants.update', $this->tenant), [
                'first_name' => 'Elena',
                'last_name' => 'Rios',
                'email' => $this->tenant->email,
                'phone' => '',
                'whatsapp_username' => '@ElenaRios',
            ])
            ->assertRedirect(route('tenants.show', $this->tenant));

        $this->assertSame('elenarios', $this->tenant->fresh()->whatsapp_username);
    }

    public function test_phone_numbers_are_normalised_to_international_digits(): void
    {
        $this->enableKapso();
        $whatsApp = app(WhatsAppService::class);

        $this->assertSame('15045559876', $whatsApp->normalizePhone('(504) 555-9876'));
        $this->assertSame('15045559876', $whatsApp->normalizePhone('+1 504 555 9876'));
        $this->assertSame('573001234567', $whatsApp->normalizePhone('+57 300 123 4567'));
        $this->assertSame('573001234567', $whatsApp->normalizePhone('0057 300 123 4567'));
        $this->assertSame('573025790274', $whatsApp->normalizePhone('573025790274'));
        $this->assertSame('12012207641', $whatsApp->normalizePhone('12012207641'));
        $this->assertSame('12012207641', $whatsApp->normalizePhone('201-220-7641'));
        $this->assertNull($whatsApp->normalizePhone('555-12'));
        $this->assertNull($whatsApp->normalizePhone(null));
    }

    public function test_reminder_goes_out_on_the_due_day_itself(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-10']);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        Http::assertSent(fn (Request $request): bool => str_contains($request['text']['body'] ?? '', 'vence hoy 11/10/2026')
            && str_contains($request['text']['body'], 'is due today 11/10/2026'));
    }

    public function test_daily_overdue_reminder_states_the_late_fee_and_total(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        $this->lease->update(['late_fee_rules' => [['type' => 'fixed', 'amount' => 35, 'grace_period_days' => 0]]]);
        Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-06', 'late_fee_applied' => 0]);

        $this->artisan('rent:send-reminders')->assertExitCode(0);

        Http::assertSent(fn (Request $request): bool => str_contains($request['text']['body'] ?? '', 'venció el 11/06/2026')
            && str_contains($request['text']['body'], 'Recargo por mora: $35.00')
            && str_contains($request['text']['body'], 'Total a pagar: $1,035.00')
            && str_contains($request['text']['body'], 'Late fee: $35.00'));
    }

    public function test_late_fee_notice_also_goes_by_whatsapp(): void
    {
        $this->enableKapso();
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'due_date' => '2026-11-06', 'status' => 'overdue', 'late_fee_applied' => 35]);

        $this->tenant->notify(new LateFeeAppliedNotification($this->lease, $payment, 35));

        Http::assertSent(fn (Request $request): bool => str_contains($request['text']['body'] ?? '', 'se aplicó un recargo por mora de $35.00')
            && str_contains($request['text']['body'], 'Total a pagar: $1,035.00'));
    }
}
